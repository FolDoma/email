<?php

namespace App\Livewire;

use App\Models\Settings;
use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;


class Main extends Component
{
    public $sheets_id;

    public function mount()
    {
        $this->get_data();
    }

    public function get_data() {
        $sheets = Settings::where("name", "sheets_id")->first();
        $this->sheets_id = $sheets->value;
    }

    public function UpdatedSheetsId(){
        $sheets = Settings::where("name", "sheets_id")->first();
        $sheets->value = $this->sheets_id;
        $sheets->save();
    }

    public function fetch_sheets()
    {
        $response = Http::get('https://docs.google.com/spreadsheets/d/' . $this->sheets_id . '/gviz/tq?tqx=out:json');
        $raw = $response->body(); // Get raw text

        dd($raw);

        // Remove the JS function wrapper
        $jsonStart = strpos($raw, '{');
        $wrappedJson = substr($raw, $jsonStart, -2); // Remove trailing ");"
        $data = json_decode($wrappedJson, true);

        // Get the rows as a clean array
        $columns = array_map(fn($col) => $col['label'], $data['table']['cols']);

        $rows = collect($data['table']['rows'])->map(function ($row) use ($columns) {
            $values = array_map(fn($cell) => $cell['v'] ?? null, $row['c']);
            return array_combine($columns, $values);
        });

        // dd($rows);

        foreach ($rows as $row) {
            // dd($row);
            if ($row['Játék'] != '' && $row['Játék'] != "Hárem" && $row['Játék'] != "Bank") {
                DB::table('games')->insert([
                    'name' => $row['Játék'],
                    'room' => $row['Helyszín'],
                ]);
            }
        }
        $this->reset();
        $this->get_data();
    }

    public function render()
    {
        return view('livewire.main');
    }
}
