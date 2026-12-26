<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    private function defaultCategories(): array
    {
        return [
            'Fever & Pain',
            'Stomach Ache',
            'Diarrhea',
            'Muscle Pain',
            'Sore Throat',
            'Flu & Cold',
            'Migraine',
            'Cream & Skin',
            'Cough',
            'Eye Care',
            'Vitamins & Others',
        ];
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category', '');

        $query = Medicine::query();

        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('medicine_name', 'like', '%' . $search . '%')
                    ->orWhere('medicine_code', 'like', '%' . $search . '%')
                    ->orWhere('indication', 'like', '%' . $search . '%');
            });
        }

        $medicines = $query->orderBy('category')->orderBy('medicine_name')->paginate(12)->withQueryString();
        $categories = $this->defaultCategories();
        $lowStockCount = Medicine::where('is_active', true)->where('stock_qty', '<=', 10)->count();

        return view('medicines.index', compact('medicines', 'categories', 'search', 'category', 'lowStockCount'));
    }

    public function create()
    {
        $categories = $this->defaultCategories();
        $medicine = null;
        return view('medicines.form', compact('medicine', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'medicine_code' => 'required|string|max:20|unique:medicines,medicine_code',
            'medicine_name' => 'required|string|max:140',
            'category' => 'required|string|max:60',
            'dosage_form' => 'required|string|max:40',
            'default_dosage' => 'required|string|max:100',
            'default_frequency' => 'required|string|max:100',
            'default_duration' => 'required|string|max:60',
            'indication' => 'required|string|max:200',
            'stock_qty' => 'required|integer|min:0|max:10000',
        ]);

        Medicine::create([
            'medicine_code' => strtoupper(trim($data['medicine_code'])),
            'medicine_name' => trim($data['medicine_name']),
            'category' => trim($data['category']),
            'dosage_form' => trim($data['dosage_form']),
            'default_dosage' => trim($data['default_dosage']),
            'default_frequency' => trim($data['default_frequency']),
            'default_duration' => trim($data['default_duration']),
            'indication' => trim($data['indication']),
            'stock_qty' => $data['stock_qty'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('medicines.index')->with('success', 'New medicine added to inventory.');
    }

    public function edit(Medicine $medicine)
    {
        $categories = $this->defaultCategories();
        return view('medicines.form', compact('medicine', 'categories'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $data = $request->validate([
            'medicine_code' => 'required|string|max:20|unique:medicines,medicine_code,' . $medicine->id,
            'medicine_name' => 'required|string|max:140',
            'category' => 'required|string|max:60',
            'dosage_form' => 'required|string|max:40',
            'default_dosage' => 'required|string|max:100',
            'default_frequency' => 'required|string|max:100',
            'default_duration' => 'required|string|max:60',
            'indication' => 'required|string|max:200',
            'stock_qty' => 'required|integer|min:0|max:10000',
        ]);

        $medicine->update([
            'medicine_code' => strtoupper(trim($data['medicine_code'])),
            'medicine_name' => trim($data['medicine_name']),
            'category' => trim($data['category']),
            'dosage_form' => trim($data['dosage_form']),
            'default_dosage' => trim($data['default_dosage']),
            'default_frequency' => trim($data['default_frequency']),
            'default_duration' => trim($data['default_duration']),
            'indication' => trim($data['indication']),
            'stock_qty' => $data['stock_qty'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('medicines.index')->with('success', 'Medicine details updated.');
    }

    public function toggleActive(Medicine $medicine)
    {
        $medicine->is_active = !$medicine->is_active;
        $medicine->save();

        return back()->with('success', 'Medicine status updated.');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Medicine deleted from list.');
    }
}
