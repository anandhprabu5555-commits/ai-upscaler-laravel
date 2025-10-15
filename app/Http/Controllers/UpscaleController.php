<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use ZipArchive;

class UpscaleController extends Controller
{
    public function index()
    {
        return view('upload'); // upload form
    }

    public function store(Request $request)
    {
        // Allow heavy image processing
        ini_set('max_execution_time', 1800);
        ini_set('memory_limit', '2048M');

        $request->validate([
            'images.*' => 'required|file|mimes:jpeg,png,webp|max:10240',
            'scale' => 'nullable|in:2,3,4,6,8',
            'model' => 'nullable|in:realesrgan-x4plus,realesrnet-x4plus,realesrgan-x4plus-anime,realesr-animevideov3',
        ]);

        // Config
        $bin   = env('UPSCALER_BIN', 'C:\\realesrgan\\realesrgan-ncnn-vulkan.exe');
        $scale = (int) $request->input('scale', 4);
        $model = $request->input('model', 'realesrgan-x4plus');

        $outputFiles = [];

        foreach ($request->file('images') as $image) {
            // Save upload
            $inputPath = $image->store('uploads', 'public');
            $inputAbs  = Storage::disk('public')->path($inputPath);

            // Output
            $outputRel = 'upscales/' . Str::uuid() . '.png';
            $outputAbs = Storage::disk('public')->path($outputRel);
            @mkdir(dirname($outputAbs), 0775, true);

            try {
                /* ---------------------------------------------------
                 * 6× UPSCALE  = (2× + 2×) + 1.5× high-quality resize
                 * --------------------------------------------------- */
                if ($scale === 6) {
                    $temp1 = Storage::disk('public')->path('upscales/' . Str::uuid() . '.png');
                    $process1 = new Process([$bin, '-i', $inputAbs, '-o', $temp1, '-s', '2', '-n', $model, '-t', '256', '-x', '-f', 'png']);
                    $process1->setTimeout(null);
                    $process1->mustRun();

                    $temp2 = Storage::disk('public')->path('upscales/' . Str::uuid() . '.png');
                    $process2 = new Process([$bin, '-i', $temp1, '-o', $temp2, '-s', '2', '-n', $model, '-t', '256', '-x', '-f', 'png']);
                    $process2->setTimeout(null);
                    $process2->mustRun();

                    // Final 1.5x using ImageMagick (Lanczos)
                    $processResize = new Process(['magick', $temp2, '-resize', '150%', '-filter', 'Lanczos', $outputAbs]);
                    $processResize->setTimeout(null);
                    $processResize->mustRun();

                    @unlink($temp1);
                    @unlink($temp2);
                }

                /* ---------------------------------------------------
                 * 8× UPSCALE  = 4× + 4× (never use 2× on x4 models!)
                 * --------------------------------------------------- */
                elseif ($scale === 8) {
                    $tempOutput = Storage::disk('public')->path('upscales/' . Str::uuid() . '.png');

                    // First pass 4x
                    $process1 = new Process([$bin, '-i', $inputAbs, '-o', $tempOutput, '-s', '4', '-n', $model, '-t', '256', '-x', '-f', 'png']);
                    $process1->setTimeout(null);
                    $process1->mustRun();

                    // Second pass 4x again (total 8x)
                    $process2 = new Process([$bin, '-i', $tempOutput, '-o', $outputAbs, '-s', '4', '-n', $model, '-t', '256', '-x', '-f', 'png']);
                    $process2->setTimeout(null);
                    $process2->mustRun();

                    @unlink($tempOutput);
                }

                /* ---------------------------------------------------
                 * NORMAL 2× / 3× / 4× UPSCALE
                 * --------------------------------------------------- */
                else {
                    $process = new Process([$bin, '-i', $inputAbs, '-o', $outputAbs, '-s', (string)$scale, '-n', $model, '-t', '256', '-x', '-f', 'png']);
                    $process->setTimeout(null);
                    $process->mustRun();
                }

                /* ---------------------------------------------------
                 * OPTIONAL POST-PROCESSING (Sharpen & Contrast)
                 * Requires ImageMagick installed and in PATH
                 * --------------------------------------------------- */
                if (file_exists($outputAbs)) {
                    try {
                        $sharpen = new Process(['magick', $outputAbs, '-sharpen', '0x1.2', '-contrast-stretch', '0.5%', $outputAbs]);
                        $sharpen->setTimeout(null);
                        $sharpen->mustRun();
                    } catch (\Exception $e) {
                        // silently skip if ImageMagick not available
                    }
                }

            } catch (ProcessFailedException $exception) {
                return back()->with('error', 'Upscaling failed for ' . $image->getClientOriginalName() . ': ' . $exception->getMessage());
            }

            if (file_exists($outputAbs)) {
                $outputFiles[] = $outputAbs;
            }
        }

        // If no successful outputs
        if (empty($outputFiles)) {
            return back()->with('error', 'No images were successfully upscaled.');
        }

        // Zip all upscaled outputs
        $zipRel = 'upscales/upscaled_' . Str::uuid() . '.zip';
        $zipAbs = Storage::disk('public')->path($zipRel);

        $zip = new ZipArchive();
        if ($zip->open($zipAbs, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($outputFiles as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
        }

        // Clean up PNGs after zipping
        foreach ($outputFiles as $file) {
            @unlink($file);
        }

        return response()->download($zipAbs, 'upscaled_images.zip')->deleteFileAfterSend(true);
    }
}
