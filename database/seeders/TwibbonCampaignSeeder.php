<?php
namespace Database\Seeders;
use App\Models\TwibbonCampaign;use Illuminate\Database\Seeder;
class TwibbonCampaignSeeder extends Seeder {public function run():void{$c=TwibbonCampaign::updateOrCreate(['slug'=>'diklat-sar-gpa'],['title'=>'Twibbon Diklat SAR Generasi Pencinta Alam SMK CB Pare','creator_name'=>'GPA SMK Canda Bhirawa Pare','description'=>'Frame placeholder: asset transparan asli belum tersedia.','visibility'=>'public','is_active'=>true]);$c->frames()->updateOrCreate(['name'=>'Placeholder GPA (asset pending)'],['frame_path'=>'twibbon/placeholder.svg','frame_width'=>1080,'frame_height'=>1080,'photo_x'=>0,'photo_y'=>0,'photo_width'=>1080,'photo_height'=>1080,'is_active'=>true]);}}
