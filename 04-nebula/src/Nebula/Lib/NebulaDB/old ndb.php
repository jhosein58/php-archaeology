<?php

namespace Nebula\Lib\NebulaDB;


class NDB
{
    private static ?NDB $instance = null;
    public string $path = '';
    public $db;
    const sign = 36963;
    private int $headerSize = 14;
    private int $pointer = 0;
    private array $dataTypes = [
        'int' => 'L',
        'int16' => 'S',
        'string25' => 'a25',
        'string' => 'a'
    ];

    public static function connection(string $db): NDB
    {
        if (is_null(self::$instance)) {
            self::$instance = new self($db);
        }
        return self::$instance;
    }

    public function __construct($db)
    {
        $this->path = $db;
        $this->openFile();
        $this->initializeMetadata();
    }

    private function openFile(): void
    {
        if (!file_exists($this->path)) {
            $this->db = fopen($this->path, "wb+");
        } else {
            $this->db = fopen($this->path, "rb+");
        }
    }

    private function read(?int $from = null, ?int $to = null)
    {
        if (!is_null($from) and !is_null($to)) {
            $this->goTo($from);
        }

        return fread($this->db, $to ?? $from);
    }

    private function readBinary(string $mode, int $from, ?int $to = null)
    {
        $read = $this->read($from, $to);
        if (!$read) {
            return null;
        } else {
            return unpack($mode, $read)[1];
        }
    }

    private function readInt32(?int $from = null)
    {
        $this->pointer += 4;
        if ($from === null) {
            return $this->readBinary('L', 4);
        }else{
            return $this->readBinary('L', $from, 4);
        }


    }

    private function readInt16(?int $from = null)
    {
        $this->pointer += 2;

        if ($from === null) {
            return $this->readBinary('S', 2);
        } else {
            return $this->readBinary('S',$from, 2);

        }


    }

    private function readText(int $from = null, ?int $to = null)
    {
        $this->pointer += $to;

        return str_replace("\0", "", $this->readBinary('a' . $to, $from, $to));
    }

    private function readText25(int $from = null)
    {
        return $this->readText($from, 25);
    }

    private function writeBinary($mode, $data, $from = null): void
    {
        if ($from !== null) {
            $this->goTo($from);
        } else {
            $this->goTo($this->pointer);
        }
        fwrite($this->db, pack($mode, $data));
    }

    private function writeInt32(int $data, ?int $from = null): int
    {
        $size = 4;
        $this->writeBinary('L', $data, $from);
        $this->pointer += $size;
        return $size;
    }

    private function writeInt16($data, $from = null): int
    {
        $size = 2;
        $this->writeBinary('S', $data, $from);
        $this->pointer += $size;
        return $size;
    }

    private function writeTextWithSize(string $data, int $size, $from = null): int
    {
        $this->writeBinary('a' . $size, $data, $from);
        $this->pointer += $size;
        return $size;
    }

    private function writeText25($data, $from = null): void
    {
        $this->writeTextWithSize($data, 25, $from);
    }

    private function string(string $data, ?int $from = null): int
    {
        $size = 0;
        if ($from !== null) {
            $from = $this->pointer;
        }
        $len = strlen($data);
        $size += $this->writeInt16($len);
        $size += $this->writeTextWithSize($data, $len, $from);
        $this->pointer += $size;
        return $size;
    }

    private function readString(?int $from = null): ?string
    {
        if ($from === null) {
            $from = $this->pointer;
        }
        $pre = $this->pointer;
        $len = $this->readInt16();
        $this->pointer = $pre + $len + 2;
        return $this->readText($from + 2, $len);
    }

    private function goTo($index): void
    {
        $this->pointer = $index;
        fseek($this->db, $this->pointer);
    }

    private function goToEnd(): void
    {
        $this->pointer = $this->getSize();
        $this->goTo($this->pointer);
    }

    private function getSize(): int
    {
        return filesize($this->path);
    }

    private function pointer(): int
    {
        return $this->pointer;
    }

    private function getSign(): int
    {
        return self::sign;
    }

    private function writeSign(): void
    {
        $this->writeInt16($this->getSign(), 0);
    }

    private function readSign(): ?int
    {
        if ($this->hasSign()) {
            return $this->read16(0, 2);
        } else {
            return null;
        }
    }

    private function hasSign(): bool
    {
        return $this->readInt16(0, 2) === $this->getSign();
    }

    private function readHeader($name)
    {
        switch ($name) {
            case 'sign':
                return $this->readSign();
            case 'tablesCount':
                return $this->read32(2, 99);
            case 'recordsCount':
                return $this->read32(6, 10);
            case 'lastTable':
                return $this->read16(10, 14);
            default:
                return null;

        }
    }

    private function updateHeader(string $name, int $value): void
    {
        switch ($name) {
            case 'tablesCount':
                $this->writeInt32($value, 2);
                break;
            case 'recordsCount':
                $this->writeInt32($value, 6);
                break;
            case 'lastTable':
                $this->writeInt32($value, 10);
                break;
        }
    }

    private function getHeaders(): array
    {
        $metadata = [];
        $this->goTo(0);
        $metadata['sign'] = $this->readHeader('sign');
        $metadata['tablesCount'] = $this->readHeader('tablesCount');
        $metadata['recordsCount'] = $this->readHeader('recordsCount');
        $metadata['lastTable'] = $this->readHeader('lastTable');
        return $metadata;
    }

    private function int($value): int
    {
        $size = 0;

        return $size;
    }

    private function metadata(array $data, $from = null)
    {
        if ($from == null) {
            $from = $this->pointer;
        }
        $this->goTo($from);

        foreach ($data as $v) {
            if ($v['type'] === 'int') {
                $this->writeInt32($v['value']);
            } else if ($v['type'] === 'string') {
                $this->string($v['value']);
            }
        }
    }

    private function initializeMetadata()
    {

        if (!$this->hasSign()) {
            $this->writeSign();
            $this->metadata([
                ['value' => 0, 'type' => 'int'],
                ['value' => 0, 'type' => 'int'],
                ['value' => 0, 'type' => 'int'],
                ['value' => 'abc', 'type' => 'string'],
                ['value' => 87, 'type' => 'int'],
            ], 2);
        }
        $this->goTo(0);
        var_dump($this->readInt16());

        var_dump($this->readInt32());
        var_dump($this->readInt32());
        var_dump($this->readInt32());

        var_dump($this->readString());
        var_dump($this->readInt32());

    }

    public function addTable(string $name, array $fields)
    {
        $this->appendText25($name);
        $count = 0;
        $size = 0;
        $this->append32(0);
        foreach ($fields as $k => $v) {
            if ($v['type'] === 'int') {
                $this->append16(1);
                $this->appendText25($k);
                $size += 27;
                $count++;
            } elseif ($v['type'] === 'text') {
                $this->append16(2);
                $this->appendText25($k);
                $size += 27;
                $count++;
            }
        }
        $p = $this->getSize() - $size - 4;
        $this->goTo($p);
        $this->writeInt32($count);

        $tableAddress = $this->getSize() - $size - 29;
        $this->updateHeader('lastTable', $tableAddress);
        $this->updateHeader('tablesCount', $this->readHeader('tablesCount') + 1);

        $pp = $this->getSize() - $size - 29;
        $this->goTo($pp);
        echo 'table: ' . ($this->readText25());
        echo '<br>';
        $this->goTo($pp + 25);


        $c = $this->read32(4);
        echo 'cols: ' . ($c);
        echo '<br>';
        $off = $pp + 29;
        for ($i = 0; $i < $c; $i++) {
            $index = ($i) * 27;
            $t = ($this->read16($off + $index, 2));
            $col = $this->readText25($off + $index + 2, 25);
            if ($t == 1) {
                echo 'int: ' . $col;
            } else {
                echo 'string: ' . $col;
            }
            echo '<br>';
        }

        var_dump($this->getHeaders());
    }
}