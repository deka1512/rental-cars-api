<?php
namespace App\Http\Resources\Api\V1;
use Illuminate\Http\Request;use Illuminate\Http\Resources\Json\JsonResource;
class VehiclePublicResource extends JsonResource
{
 public function toArray(Request $request):array
 {
  return ['id'=>$this->id,'registration_number'=>$this->registration_number,'year'=>$this->year,'color'=>$this->color,'seats'=>$this->seats,'transmission'=>$this->transmission,'fuel_type'=>$this->fuel_type,'rental_modes'=>['with_driver'=>$this->has_driver_option,'self_drive'=>$this->self_drive_allowed],'description'=>$this->description,'features'=>$this->features,'model'=>$this->whenLoaded('model',fn()=>['id'=>$this->model->id,'name'=>$this->model->name,'brand'=>$this->model->brand?->name,'category'=>$this->model->category?->name]),'photos'=>$this->whenLoaded('photos',fn()=>$this->photos->map(fn($photo)=>['id'=>$photo->id,'path'=>$photo->path,'alt_text'=>$photo->alt_text,'is_cover'=>$photo->is_cover,'position'=>$photo->position])->values())];
 }
}
