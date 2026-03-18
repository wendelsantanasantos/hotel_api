<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Console\Command;

class ReadXml extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:read-xml';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Realiza a leitura do arquivo xml para inserção no db';

  
    /**
     * Execute the console command.
     */

    //metodos de importação
    private function importXmlHotels($xml){
        foreach ($xml->hotel as $hotel) {
            try {
            Hotel::updateOrCreate(['id' => (int) $hotel['id']],
            [
                'name' => (string) $hotel->name
            ]);
            $this->info("Hotel " . $hotel->name . " importado com sucesso.");

            } catch (\Exception $e) {
                $this->error("Erro ao ler o arquivo: " . $e->getMessage());
            }
        }
    }

    private function importXmlRooms($xml){
        foreach ($xml->room as $room) {
            try {
            Room::updateOrCreate(['id' => (int) $room['id']],
            [
                'hotel_id' => (int) $room['hotel_id'],
                'name' => (string) $room,
                'inventory_count' => (int) $room['inventory_count']
            ]);
            $this->info("Room " . $room . " importado com sucesso.");

            } catch (\Exception $e) {
                $this->error("Erro ao ler o arquivo: " . $e->getMessage());
            }
        }
    }

    private function importXmlReservations($xml){
        foreach ($xml->reservation as $reservation) {
            try {
            Reservation::updateOrCreate(['id' => (int) $reservation->id],
            [   
                'room_id' => (int) $reservation->room->id,
                'room_reservation_id' => (int) $reservation->room->roomreservation_id,
                'customer_first_name' => (string) $reservation->customer->first_name,
                'customer_last_name' => (string) $reservation->customer->last_name,
                'arrival_date' => (string) $reservation->room->arrival_date,
                'departure_date' => (string) $reservation->room->departure_date,
                'currency_code' => (string) $reservation->room->currencycode,
                'meal_plan' => (string) trim($reservation->room->meal_plan, "."),
                'guest_count' => (int) $reservation->room->guest_counts->guest_count['count'],
                'total_price' => (float) $reservation->room->totalprice,
                'reservation_date' => (string) $reservation->date . " " . (string) $reservation->time

            ]);
            $this->info("Reservation " . $reservation->id . " importado com sucesso.");

            } catch (\Exception $e) {
                $this->error("Erro ao ler o arquivo: " . $e->getMessage());
            }
        }
    }
    public function handle()
    {

    //caminho dos arquivos xml
    $xmlPath = database_path("/xml");
    $files = [
        'hotels.xml',
        'rooms.xml',
        'reservations.xml'
    ];


    foreach ($files as $file) {
        try {
        $xmlFile = simplexml_load_file($xmlPath . "/" . $file);
        match($file){
            'hotels.xml' => $this->importXmlHotels($xmlFile),
            'rooms.xml' => $this->importXmlRooms($xmlFile),
            'reservations.xml' => $this->importXmlReservations($xmlFile), 
        };
        }catch (\Exception $e) {
            $this->error("Erro ao ler o arquivo: " . $e->getMessage());
        }
    }
       
    }
}
