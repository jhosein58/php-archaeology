<?php
ini_set('memory_limit', '1G');
require 'lib/autoload.php';

use NebuWave\Core\PCM\PCM;
use NebuWave\Core\AudioEngine\MusicTheory\Frequency;
use NebuWave\Core\AudioEngine\Generators\Oscillator\WaveTableOSC\WaveTableOSC;
$app = \NebuWave\Core\Application::launch();
$bpm = new \NebuWave\Core\AudioEngine\Time\BPM(80);
$pcm = new PCM();

$wavGenerator = WaveTableOSC::make([
    'value' => new \NebuWave\Core\AudioEngine\ValueSource\Val(
        new \NebuWave\Core\AudioEngine\ValueSource\Envelope\ArEnv([1, $bpm->beats(0.25)],[0.3, $bpm->beats(1.75)])
    )
], $pcm,
    [1, 0], [0.2, 20], [0.8, 0], [0.7, 50], [0.1, 0]
);

$wavGenerator->generate(Frequency::fromNote('C', 6), $bpm->beats(2));
$wavGenerator->generate(Frequency::fromNote('D', 6), $bpm->beats(2));
$wavGenerator->generate(Frequency::fromNote('E', 6), $bpm->beats(2));
$wavGenerator->generate(Frequency::fromNote('F', 6), $bpm->beats(2));

$wav = \NebuWav\Facades\Wav::open('test.wav');
$wav->writePcm($pcm->data);
