<?php
declare(strict_types=1);

namespace App\Jobs;

use App\Contracts\Product\ProductRepositoryInterface;
use App\DTO\OldDbMigration\OldProductDbDTO;
use App\Jobs\Product\ProductMediaProcessJob;
use App\Models\Product\Product;
use App\Repositories\Product\ProductB2cPriceRepository;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TransferProcessOldProductsJob implements ShouldQueue
{
    use Queueable;

    private $productRepository;

    private $productB2cPriceRepository;

    /**
     * Create a new job instance.
     */
    public function __construct(private array $oldProducts)
    {
        $this->productRepository = app(ProductRepositoryInterface::class);
        $this->productB2cPriceRepository = app(ProductB2cPriceRepository::class);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->oldProducts as $oldProduct) {
            $oldProductDto = new OldProductDbDTO(
                collect($oldProduct)->toArray()
            );

            if (! Product::whereId($oldProduct->id)->exists()) {
                /* try {
                    $newProduct = $productRepository->store($oldProductDto);
                } catch (UniqueConstraintViolationException $e) {
                    $this->command->error('Error migrating product ID: '.$oldProduct->id.' - '.$e->getMessage());
                    break;
                } catch (\Exception $e) {
                    $this->command->error('Error migrating product ID: '.$oldProduct->id.' - '.$e->getMessage());
                    continue; // Skip to the next product if an error occurs
                } */
                $newProduct = $this->productRepository->storeWithoutSearchSync($oldProductDto);
                // ProductB2cPrice
                $this->productB2cPriceRepository->update($oldProductDto->getPriceDto($newProduct->id), $newProduct->id);

                // ProductMedia
                $gallery_path = 'images/products/'.$oldProduct->id.'/gallery/';

                $makegallery = $this->makegallery($gallery_path);
                if ($makegallery) {
                    $main_thumb = basename($oldProduct->thumb);

                    $img = [];
                    $thumb = [];

                    foreach ($makegallery as $i => $file) {
                        if ($file !== $main_thumb) {
                            $img[$i] = $gallery_path.$file;
                            $thumb[$i] = $gallery_path.'thumbs/thumb_'.$file;

                            /* -----------Get Image Size--------- */
                            /*array:7 [
                            0 => 70
                            1 => 100
                            2 => 2
                            3 => "width="70" height="100""
                            "bits" => 8
                            "channels" => 3
                            "mime" => "image/jpeg"
                            ]*/
                            /*$img_size[$i] = getImageSize(s3image($img[$i]));
                            $img_size_thumb[$i] = getImageSize(s3image($thumb[$i]));*/
                        }
                    }
                    /* ----------Make thumb image first one-------- */
                    if ($main_thumb) {
                        array_unshift($img, $gallery_path.$main_thumb);
                        array_unshift($thumb, $gallery_path.'thumbs/thumb_'.$main_thumb);
                    }

                    /*$img_size[0] = getImageSize(s3image($gallery_path.$main_thumb));
                    $img_size_thumb[0] = getImageSize(s3image($gallery_path.'thumbs/thumb_'.$main_thumb));*/
                }

                $folderPath = storage_path('tmp/images/product/'.$newProduct->id);
                $this->createDirectory($folderPath);

                // Upload to new storage
                $screenSizes = config('settings.screenSizes_1');

                if (is_array($makegallery)) {
                    foreach ($makegallery as $key => $imageSrc) {
                        $imagePath = $folderPath.'/'.addTimestampToFileName(basename($imageSrc));

                        $file = Storage::disk('old_s3')->get($imageSrc);
                        file_put_contents(
                            $imagePath,
                            $file
                        );

                        $validatedRequest['type'] = 'image';
                        $validatedRequest['alt'] = $newProduct->product_name.' image '.($key + 1);
                        $validatedRequest['product_id'] = $newProduct->id;
                        $validatedRequest['is_primary'] = ($key === 0) ? 1 : 0;
                        $validatedRequest['is_active'] = 1;

                        foreach ($screenSizes as $screenSize => $imgWidth) {
                            // $this->command->info('Processing image: '.$imagePath.' for screen size: '.$screenSize);
                            ProductMediaProcessJob::dispatch(
                                $imagePath,
                                $screenSize,
                                $validatedRequest,
                                null,
                                $imgWidth,
                            );
                        }
                    }
                }

                // $this->command->info(($productKey + 1).' - #'.$oldProduct->id.' migrated');
                Log::channel('custom')->info('Product #'.$oldProduct->id.' migrated');
                // die('Stopped');
            }
        }
    }

    public function makegallery($dir, $s3 = true)
    {
        if ($s3 === true) {
            try { // Error executing "ListObjects" -> error occurrs sometines
                $filtered = [];
                $files = Storage::disk('old_s3')->files($dir);
                foreach ($files as $key => $file) {
                    $info = pathinfo($file);
                    if (($info['extension'] === 'jpg') || ($info['extension'] === 'jpeg') || ($info['extension'] === 'png') || ($info['extension'] === 'gif') || ($info['extension'] === 'jfif')) {
                        $filtered[] = $file; // 'https://s3.ap-south-1.amazonaws.com/getkraft-dev/'.
                    }
                }

                return $filtered;
            } catch (Exception $e) {
                // dd($e->getMessage());
            }

            return;
        }

        if (is_dir($dir)) {
            $dh = opendir($dir);
            $i = 0;
            while (($file = readdir($dh)) !== false) {
                if (filetype($dir.$file) === 'file') {
                    $image_type = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if ($image_type === 'jpg' || $image_type === 'jpeg' || $image_type === 'png' || $image_type === 'gif') {
                        $filename[$i] = $file;
                        $i = $i + 1;
                    }
                }
            }
            closedir($dh);
            if (isset($filename)) {
                return $filename;
            }
        }
    }

    public function createDirectory($directoryName)
    {
        if (! is_dir($directoryName)) {
            // Directory doesn't exist, so create it
            if (mkdir($directoryName, 0777, true)) {
                return "Directory '$directoryName' created successfully.";
            } else {
                return "Error creating directory '$directoryName'.";
            }
        } else {
            // Directory already exists
            return "Directory '$directoryName' already exists.";
        }
    }
}
