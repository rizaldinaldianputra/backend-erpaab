<?php

namespace App\Helpers\Utility;

use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Models\Pos; // Pastikan model Pos sudah ada

class Localization
{
    /**
     * Konversi waktu ke UTC
     */
    public static function convertTimeToUTC($timestamp)
    {
        return Carbon::parse($timestamp)->setTimezone('UTC');
    }

    /**
     * Konversi waktu ke timezone user berdasarkan cabang
     */
    public static function convertTimeToUserBranch($timestamp, $timezone)
    {
        return Carbon::parse($timestamp)->setTimezone($timezone);
    }

    /**
     * Ambil lokasi dari latitude dan longitude
     */
    public static function getDataFromLatLong($latitude, $longitude)
    {
        try {
            $client = new Client(['verify' => false]);
            $result = $client->get('https://maps.adonara.co.id/reverse', [
                'query' => [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude
                ]
            ]);

            if ($result->getStatusCode() === 502) {
                throw new \Exception("Maaf, sedang ada gangguan. Lokasi akan diupdate nanti.", 400);
            }

            return json_decode($result->getBody()->getContents());
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Hitung jarak dari lokasi user ke lokasi lain (misal: POS atau kantor)
     */
    public static function calculateDistance($latitude1, $longitude1, $latitude2, $longitude2)
    {
        $theta = floatval($longitude1) - floatval($longitude2);
        $miles = (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2))) +
                 (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);

        $distance['miles'] = $miles * 60 * 1.1515;
        $distance['kilometers'] = $distance['miles'] * 1.609344;
        $distance['meters'] = $distance['kilometers'] * 1000;

        return $distance['meters']; // Kembalikan dalam meter
    }

    /**
     * Cek apakah user berada dalam radius lokasi tertentu
     */
    public static function checkIsInsideRadius($latitude, $longitude, $branch_latitude, $branch_longitude, $branch_radius)
    {
        $distance = self::calculateDistance($latitude, $longitude, $branch_latitude, $branch_longitude);
        return $distance <= $branch_radius;
    }

    /**
     * Dapatkan POS (point of service) terdekat berdasarkan latitude & longitude
     */
    public static function getNearestPos($latitude, $longitude, $branch_id)
    {
        // Ambil semua POS dalam cabang yang sesuai
        $pos_list = Pos::where('branch_id', $branch_id)->get();
        $nearestPos = null;
        $shortestDistance = PHP_FLOAT_MAX;

        foreach ($pos_list as $pos) {
            $distance = self::calculateDistance($latitude, $longitude, $pos->latitude, $pos->longitude);

            // Cek apakah berada dalam radius POS
            if ($distance <= $pos->radius) {
                if ($distance < $shortestDistance) {
                    $shortestDistance = $distance;
                    $nearestPos = $pos;
                }
            }
        }

        return [
            'pos' => $nearestPos,
            'distance' => $nearestPos ? $shortestDistance : null
        ];
    }

}
