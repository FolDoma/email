<?php

namespace App\Livewire;

use App\Jobs\SendInfoEmailJob;
use App\Mail\InfoEmail;
use App\Models\Entities;
use App\Models\Settings;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class Main extends Component
{
    public $sheets_id, $entities, $entities_count;

    public function mount()
    {
        $this->get_data();
    }

    public function get_data()
    {
        $sheets = Settings::where("name", "sheets_id")->first();
        $this->sheets_id = $sheets->value;
        $this->entities = Entities::all();
        $this->entities_count = Entities::count();
    }

    public function UpdatedSheetsId()
    {
        $sheets = Settings::where("name", "sheets_id")->first();
        $sheets->value = $this->sheets_id;
        $sheets->save();
        $this->get_data();
    }

    public function sendTestEmail()
    {
        $name = "Jankovics Pista";
        $qr_code = "Test123";
        $file_path = Storage::disk('public')->path('GólyaTábor_infók.docx');

        if (!file_exists($file_path)) {
            dd("File not found at: $file_path");
        }

        Mail::to('demonkecske1@gmail.com')->send(new InfoEmail($name, $qr_code, $file_path));
    }

    public function sendInfoEmail()
    {
        $file_path = Storage::disk('public')->path('GólyaTábor_infók.docx');

        if (!file_exists($file_path)) {
            dd("File not found at: $file_path");
        }

        foreach ($this->entities as $entity) {
            SendInfoEmailJob::dispatch(
                $entity->email,
                $entity->name,
                $entity->qr_code,
                $file_path
            );
        }
    }


    public function fetch_sheets()
    {

        Entities::truncate();
        $response = Http::get('https://docs.google.com/spreadsheets/d/' . $this->sheets_id . '/gviz/tq?tqx=out:json');
        $raw = $response->body();

        // Remove Google wrapper robustly
        $json = preg_replace('/^.*setResponse\((.*)\);?$/s', '$1', $raw);
        $data = json_decode($json, true);

        if (!$data) {
            dd(json_last_error_msg());
        }

        // Use first row as headers
        $headerRow = $data['table']['rows'][0]['c'];
        $columns = array_map(fn($cell) => $cell['v'] ?? null, $headerRow);

        // Map the rest of the rows
        $rows = collect($data['table']['rows'])->skip(1)->map(function ($row) use ($columns) {
            $values = array_map(fn($cell) => $cell['v'] ?? null, $row['c']);
            return array_combine($columns, $values);
        });

        // dd($rows);

        // Insert into DB
        foreach ($rows as $row) {
            DB::table('entities')->insert([
                'qr_code' => $row['QR kód'],
                'class' => $row['Osztály'],
                'name' => $row['TA_NEV'],
                'email' => $row['JED_EMAIL'],
            ]);
        }
        $this->get_data();
    }

    public function render()
    {
        return view('livewire.main');
    }
}
