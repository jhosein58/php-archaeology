<?php

namespace NebuWav\Wav\File;


use NebuMath\Standard\DataConversion\BinaryConversion;
use NebuWav\PCM\PCMFactory;
use NebuWav\Wav\Configs\Header;
use NebuBin\Core\Builders\FileBuilder;
use NebuWav\PCM\Drivers\Interface\PCMEncoderInterface;

class Wav
{
    private string $path;
    private FileBuilder $fileBuilder;
    private array $pcm = [];
    public array $headers = [];
    public array $defaultHeaders = [];
    public const HEADER_SIZE = 44;
    private PCMEncoderInterface $driver;

    public function __construct(FileBuilder $file, array $defaultHeaders = [])
    {
        $this->fileBuilder = $file;
        $this->path = $this->fileBuilder->file->path;
        $this->defaultHeaders = $defaultHeaders;

        if ($this->isValidWav()) {
            $this->setHeaders();
        }else{
            $this->initHeaders();
        }
        $this->setDriver();
    }
    private function initHeaders(): void{

        $initHeaders = Header::$init;
        foreach ($this->defaultHeaders as $k => $v){
            $initHeaders[$k] = $v;
        }

        [$blockAlign, $byteRate] = $this->calculateHeader(
            $initHeaders['SampleRate'],
            $initHeaders['NumChannels'],
            $initHeaders['BitsPerSample'],
        );

        $initHeaders['ByteRate'] = $byteRate;
        $initHeaders['BlockAlign'] = $blockAlign;

        $this->writeAllHeaders($initHeaders);
    }
    private function calculateBlockAlign($numChannels, $bitDepth): int{
        return ($numChannels * $bitDepth) / 8;
    }
    private function calculateByteRate($sampleRate, $numChannels, $bitDepth): int{
        return $this->calculateBlockAlign($numChannels, $bitDepth) * $sampleRate;
    }
    private function calculateHeader($sampleRate, $numChannels, $bitDepth): array{
        return [
            $this->calculateBlockAlign($numChannels, $bitDepth),
            $this->calculateByteRate($sampleRate, $numChannels, $bitDepth)
        ];
    }
    private function goToAnd(int $pos): FileBuilder
    {
        return $this->fileBuilder->goTo($pos);
    }

    private function readHeader(string $name): mixed
    {
        $header = $this->headers[$name] ?? null;
        if (!is_null($header)) return $header;

        $headerData = Header::$headers[$name] ?? null;
        if (is_null($headerData)) return null;

        return $this->goToAnd($headerData[2])->read($headerData[0], $headerData[1]);
    }

    private function FormatHeader(): array
    {
        return [
            $this->readHeader('ChunkID'),
            $this->readHeader('Format'),
            $this->readHeader('Subchunk1ID'),
            $this->readHeader('Subchunk2ID')
            ];
    }

    public function isValidWav(): bool
    {
        return $this->FormatHeader() === ['RIFF', 'WAVE', 'fmt', 'data'];
    }

    private function setHeaders(): void
    {
        foreach (Header::$headers as $name => $value) {
            $this->headers[$name] = $this->readHeader($name);
        }
    }

    public function setDriver(): void
    {
        $this->driver = PCMFactory::create($this->headers['BitsPerSample']);
    }

    public function writeHeader(string $name, mixed $value): void
    {
        $headerData = Header::$headers[$name] ?? null;
        if (is_null($headerData)) return;
        $this->goToAnd($headerData[2])->write($headerData[0], $value);
        $this->headers[$name] = $value;
    }
    public function writeAllHeaders(array $headers): void{
        foreach ($headers as $k => $v) {
            $this->writeHeader($k, $v);
        }
    }
    public function samplesCount(): int
    {
        return $this->readHeader('Subchunk2Size') / $this->readHeader('BlockAlign');
    }

    public function sampleOffset(int $offset): int
    {
        return $this::HEADER_SIZE + ($offset * $this->readHeader('BlockAlign'));
    }

    public function readSample(int $offset): mixed
    {

        $bits = $this->readHeader('BitsPerSample');

        if (Header::$dataFormFactor[$bits][0] === 'C3') {
            $bytes = $this->goToAnd($offset)->readRaw(3);
            return BinaryConversion::toSignedInt24($bytes);
        } else {
            return $this->goToAnd($offset)->read(Header::$dataFormFactor[$bits][0], Header::$dataFormFactor[$bits][1]);
        }

    }

    public function getSample(int $offset): array
    {
        $numChannels = $this->readHeader('NumChannels');
        $sampleSize = $this->readHeader('BlockAlign') / $numChannels;
        $result = [];
        for ($i = 0; $i < $numChannels; $i++) {
            $result[] = $this->driver->decode($this->readSample($offset + ($i * $sampleSize)));
        }
        return $result;
    }

    public function getPcm(): array
    {
        $allSamples = $this->samplesCount();
        $data = [];
        for ($i = 0; $i < $allSamples; $i++) {
            $pos = $this->sampleOffset($i);
            $data[] = $this->getSample($pos);
        }
        return $data;
    }

    private function appendSample(...$value): void{
        $bits = $this->readHeader('BitsPerSample');
        $this->fileBuilder->goToEnd();
        foreach ($value as $v) {
            $this->fileBuilder->write(Header::$dataFormFactor[$bits][0],
            $this->driver->encode($v)
            );
        }
    }
    private function increaseHeader(string $headerName, int $value): void{
        $this->writeHeader($headerName, $this->readHeader($headerName) + $value);
    }
    public function writeSample(...$value): void{
        $this->appendSample(...$value);

        $eachSampleSize = $this->readHeader('BitsPerSample') / 8;
        $totalSize = 0;
        foreach ($value as $v) {
            $totalSize += $eachSampleSize;
        }
        $this->increaseHeader('Subchunk2Size', $totalSize);
        $this->writeHeader('ChunkSize', 36 + $this->readHeader('Subchunk2Size'));
    }
    public function writePcm(array $pcm): void{
        foreach ($pcm as $sample) {
            $this->writeSample($sample[0], $sample[1]);
        }
    }
}