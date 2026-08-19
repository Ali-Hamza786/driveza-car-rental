<?php

namespace App\Http\Controllers;

use App\Enums\CarTypeEnum;
use App\Enums\Enums\FuelTypeEnum;
use App\Models\Car;
use App\Models\UserCar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::query()->orderBy('name', 'asc')->paginate(50);
        $fuelTypes = FuelTypeEnum::class;
        $carTypes = CarTypeEnum::class;
        return view('my-cars.index', [
            'cars' => $cars,
            'fuelTypes' => $fuelTypes,
            'carTypes' => $carTypes
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fuelTypes =  [];
        $carTypes = [];
        foreach (FuelTypeEnum::cases() as $type) {
            $fuelTypes[] = ['label' => $type->name, 'value' => $type->value];
        }

        foreach (CarTypeEnum::cases() as $type) {
            $carTypes[] = ['label' => $type->name, 'value' => $type->value];
        }

        return view('my-cars.create', [
            'fuelTypes' => $fuelTypes,
            'carTypes' => $carTypes
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('cars', 'name')],
            'rate' => ['required', 'numeric'],
            'seats' => ['required', 'numeric'],
            'transmission' => ['required', 'in:m,a'],
            'fuel_type' => ['required', Rule::enum(FuelTypeEnum::class)],
            'car_type' => ['required', Rule::enum(CarTypeEnum::class)],
            'is_featured' => ['required', 'boolean'],
            'image' => ['required', 'image', 'max:2048']
        ]);

        $newFileName = Str::uuid() . '.' . $request->image('image')->extension();
        $request->file('image')->move(public_path('uploads/cars'), $newFileName);

        $validatedData['image'] = 'uploads/cars' . '/' . $newFileName;
        Car::query()->create($validatedData);
        Session::flash('success', 'Car has been added');
        return to_route('my-cars.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = Car::query()->findOrFail($id);
        $fuelTypes =  [];
        $carTypes = [];
        foreach (FuelTypeEnum::cases() as $type) {
            $fuelTypes[] = ['label' => $type->name, 'value' => $type->value];
        }

        foreach (CarTypeEnum::cases() as $type) {
            $carTypes[] = ['label' => $type->name, 'value' => $type->value];
        }

        return view('my-cars.edit', [
            'fuelTypes' => $fuelTypes,
            'carTypes' => $carTypes,
            'car' => $car
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('cars', 'name')->ignore($id)],
            'rate' => ['required', 'numeric'],
            'seats' => ['required', 'numeric'],
            'transmission' => ['required', 'in:m,a'],
            'fuel_type' => ['required', Rule::enum(FuelTypeEnum::class)],
            'car_type' => ['required', Rule::enum(CarTypeEnum::class)],
            'is_featured' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'max:2048']
        ]);
        $car = Car::query()->findOrFail($id);

        // Remove Old Image
        if ($request->hasFile('image')) {
            if (file_exists(public_path($car->image)))
                File::delete(public_path($car->image));

            $newFileName = Str::uuid() . '.' . $request->image('image')->extension();
            $request->file('image')->move(public_path('uploads/cars'), $newFileName);

            $validatedData['image'] = 'uploads/cars' . '/' . $newFileName;
        }


        $car->update($validatedData);
        Session::flash('success', 'Car has been updated');
        return to_route('my-cars.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = Car::query()->findOrFail($id);

        if (blank($car->is_returned)) {
            Session::flash('error', 'Car has not been returned');
            return to_route('my-cars.index');
        }

        if (file_exists(public_path($car->image)))
            File::delete(public_path($car->image));

        $car->delete();
        Session::flash('success', 'Car has been removed');
        return to_route('my-cars.index');
    }

    public function carReturned(string $id)
    {
        $car = Car::findOrFail($id);

        $car->is_returned = true;
        $car->save();
        Session::flash('success', "$car->name has been returned");
        return to_route('my-cars.index');
    }

    public function history()
    {
        $cars = UserCar::query()->latest()->with(['user', 'car'])->paginate(50);
        return view('car-history', [
            'records' => $cars
        ]);
    }
}
