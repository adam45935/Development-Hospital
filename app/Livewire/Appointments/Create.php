<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use Livewire\Component;
use phpDocumentor\Reflection\PseudoTypes\False_;

class Create extends Component
{
    public $doctors=[];
    public $sections;
    public $doctor;
    public $section;
    public $name;
    public $email;
    public $phone;
    public $notes;
     public $message= false;
     public function mount(){

      $this->sections = Section::get();
      $this->doctors = Doctor::all();

    }
    public function render()
{
    return view('livewire.appointments.create', [
        'sections' => Section::get()
    ]);
}
// public $section; // قيمة القسم المختار

public function updatedSection($value)
{
    $this->doctors = Doctor::where('section_id', $value)->get();

}
 public function store(){

        $appointments = new Appointment();
        $appointments->doctor_id = $this->doctor;
        $appointments->section_id = $this->section;
        $appointments->name = $this->name;
        $appointments->email = $this->email;
        $appointments->phone = $this->phone;
        $appointments->notes = $this->notes;
        $appointments->save();
        $this->message =true;
     // إرسال رسالة نجاح للواجهة
    //$this->dispatchBrowserEvent('appointment-confirmed');

    // تفريغ الحقول بعد الحفظ
    $this->reset(['name', 'email', 'phone', 'notes', 'doctor', 'section']);
    }
}
