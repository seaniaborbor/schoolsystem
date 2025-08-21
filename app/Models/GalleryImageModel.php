<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryImageModel extends Model
{
    protected $table      = 'gallery_images';
    protected $primaryKey = 'galImgId';

    protected $allowedFields = [
        'galImgPic',
        'galImgDescription',
        'galImgPicCreatedAt',
        'galImgPicCreatedBy'
    ];
}
