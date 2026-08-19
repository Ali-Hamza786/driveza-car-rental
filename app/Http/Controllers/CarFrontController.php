<?php

namespace App\Http\Controllers;

use App\Enums\CarTypeEnum;
use App\Enums\Enums\FuelTypeEnum;
use App\Models\Car;
use App\Models\UserCar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CarFrontController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::when($request->filled('search'), fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->filled('rate'), fn($q) => $q->where('rate', '>=', $request->rate))
            ->when($request->filled('car_type'), fn($q) => $q->where('car_type', $request->car_type))
            ->when($request->filled('fuel_type'), fn($q) => $q->whereIn('fuel_type', $request->fuel_type))
            ->paginate(30);

        $prices = Car::selectRaw("MIN(RATE) as min_rate, MAX(RATE) as max_rate")->first();

        $carType = CarTypeEnum::class;
        $fuelType = FuelTypeEnum::class;
        return view('car-list', [
            'cars' => $cars,
            'carType' => $carType,
            'fuelType' => $fuelType,
            'prices' => $prices
        ]);
    }

    public function home()
    {
        $data = ['hero_car' => Car::latest()->first()];
        $data['featured_cars'] = Car::latest()->where('is_featured', true)->limit(4)->get();
        $data['carType'] = CarTypeEnum::class;
        $data['fuelType'] = FuelTypeEnum::class;

        return view('welcome', $data);
    }

    public function findCar(string $id)
    {
        $car = Car::findorFail($id);
        $carType = CarTypeEnum::class;
        $fuelType = FuelTypeEnum::class;

        $data = [
            'car' => $car,
            'carType' => $carType,
            'fuelType' => $fuelType,
        ];

        if (!$car->is_returned)
            $data['renter'] = UserCar::query()->with('user')->where('car_id', $car->id)->latest()->first();

        return view('car-detail', $data);
    }

    public function bookCar()
    {
        $data = ['cars' => Car::select('id', 'name')->where('is_returned', true)->get()];

        return view('car-book', $data);
    }

    public function storeHistory(Request $request)
    {
        $validatedData = $request->validate([
            'car_id' => ['required'],
            'pickup_date' => ['required', 'date'],
            'return_date' => ['required', 'date']
        ]);

        $car = Car::query()->findOrFail($validatedData['car_id']);
        $days =  intval(Carbon::parse($validatedData['pickup_date'])->diffInDays(Carbon::parse($validatedData['return_date'])) + 1);

        if (Carbon::parse($validatedData['return_date'])->lte(now())) {
            Log::error('return date must be greater then today');
            throw new \Exception('return date must be greater then today');
        }

        DB::transaction(function () use ($car, $days, $request, $validatedData) {
            $car->history()->attach($request->user()->id, [
                'pick_date' => $validatedData['pickup_date'],
                'return_date' => $validatedData['return_date'],
                'amount' => $car->rate * $days
            ]);

            $car->is_returned = false;
            $car->save();
        });

        Session::flash('success', 'Car Booked');
        return to_route('booking');
    }
}
