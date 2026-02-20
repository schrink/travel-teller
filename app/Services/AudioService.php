<?php

namespace App\Services;

use FFMpeg;
use FFMpeg\Format\Audio\Mp3;
use FFMpeg\Coordinate\TimeCode;
use Illuminate\Support\Facades\Storage;

class AudioService
{
    protected $ffmpeg;

    public function __construct()
    {
        $this->ffmpeg = FFMpeg\FFMpeg::create([
            'ffmpeg.binaries' => '/opt/homebrew/bin/ffmpeg',
            'ffprobe.binaries' => '/opt/homebrew/bin/ffprobe',
        ]);
    }

    public function combineAudio($speechFilename, $musicFilename)
    {
        $speechFile = Storage::disk('local')->path("audio_narrations/{$speechFilename}");
        $musicFile = Storage::disk('local')->path("audio_background/{$musicFilename}");
        $outputFile = Storage::disk('local')->path("audio_narrations_mix/{$speechFilename}");

        // Calculate the duration of the speech in seconds
        $ffprobe = FFMpeg\FFProbe::create();
        $duration = (int)$ffprobe->format($speechFile)->get('duration');

        // Calculate the fade-out start time and total duration
        $fadeOutStart = $duration + 7; // 5 seconds of initial music + 2 seconds after speech
        $totalDuration = $fadeOutStart + 2; // Adding 2 seconds for the fade-out

        // Combine the audio streams, apply EQ, reverb, and adjust volume
//        $filterComplex = "[0:a]adelay=5s|5s,aeval=val(0)|val(0),aecho=0.9:0.5:6:0.2[a1];"
//            . "[1:a]volume=0.08[a2];"
//            . "[a1][a2]amix=inputs=2:duration=longest[aout];"
//            . "[aout]afade=t=out:st={$fadeOutStart}:d=2,atrim=0:{$totalDuration}[aout]";

        $filterComplex = "[0:a]adelay=5s|5s,pan=stereo|c0=c0|c1=c0[speech];"
            . "[1:a]volume=0.08[music];"
            . "[speech][music]amix=inputs=2:duration=longest[aout];"
            . "[aout]afade=t=out:st={$fadeOutStart}:d=2,atrim=0:{$totalDuration}[aout]";


        $command = "ffmpeg -y -i {$speechFile} -i {$musicFile} -filter_complex \"{$filterComplex}\" -acodec libmp3lame -ab 192k -map \"[aout]\" {$outputFile}";

        shell_exec($command);
    }

    public function processWithStereoTool($inputFilename)
    {
        $inputFile = Storage::disk('local')->path("audio_narrations_mix/{$inputFilename}");
        $tempWavFile = Storage::disk('local')->path("audio_temp/{$inputFilename}.wav");
        $tempWavOutputFile = Storage::disk('local')->path("audio_temp/{$inputFilename}_processed.wav");
        $outputFile = Storage::disk('local')->path("audio_processed/{$inputFilename}");
        $stsFile = Storage::disk('local')->path("2.sts");
        $stereoToolPath = Storage::disk('local')->path("stereo_tool_mac");

        // Decode MP3 to WAV using LAME
        $lameDecodeCommand = "lame --decode {$inputFile} {$tempWavFile}";
        exec($lameDecodeCommand, $output, $return_var);

        if ($return_var !== 0) {
            echo "LAME failed to execute or encountered an error.\n";
            return;
        }

        // Debug: Check if tempWavFile is created
        if (file_exists($tempWavFile)) {
            echo "Temp WAV file created.\n";
        } else {
            echo "Temp WAV file not created.\n";
            return;
        }

        // Process WAV with Stereo Tool
        $stereoToolCommand = "{$stereoToolPath} {$tempWavFile} {$tempWavOutputFile} -s {$stsFile}";
        //$stereoToolCommand = "{$stereoToolPath} {$tempWavFile} {$tempWavOutputFile}  -p Web/BSO";
        exec($stereoToolCommand, $output, $return_var);

        if ($return_var !== 0) {
            echo "Stereo Tool failed to execute or encountered an error.\n";
            return;
        }

        // Debug: Check if Stereo Tool modified the file
        if (file_exists($tempWavOutputFile)) {
            echo "File processed by Stereo Tool.\n";
        } else {
            echo "File not processed by Stereo Tool.\n";
            return;
        }

        // Encode WAV back to MP3 using LAME with CD quality
        $lameEncodeCommand = "lame -b 320 {$tempWavOutputFile} {$outputFile}";
        exec($lameEncodeCommand, $output, $return_var);

        if ($return_var !== 0) {
            echo "LAME failed to execute or encountered an error during encoding.\n";
            return;
        }

        // Delete temporary WAV files
        if (file_exists($tempWavFile)) {
            //unlink($tempWavFile);
        }
        if (file_exists($tempWavOutputFile)) {
            //unlink($tempWavOutputFile);
        }
    }


}
