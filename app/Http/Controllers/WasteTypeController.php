<?php

namespace App\Http\Controllers;

use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WasteTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = WasteType::query();

        if ($request->has('status'))
            $query->where('status', $request->status);
        if ($request->has('search'))
            $query->where('name', 'like', '%' . $request->search . '%');
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        $wasteTypes = $query->paginate(15)->appends($request->query());
        return view('wasteTypes.list', compact('wasteTypes'));
    }
    public function create()
    {
        return view('wasteTypes.create');
    }
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:waste_types,name',
            'status' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        WasteType::create([
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()->route('waste-types.index')
            ->with('success', 'Tullantı tipi uğurla yaradıldı');
    }
    public function info(WasteType $wasteType)
    {
        $wasteType->load(['orders', 'deliveries']);
        return view('wasteTypes.info', compact('wasteType'));
    }
    public function edit(WasteType $wasteType)
    {
        return view('wasteTypes.edit', compact('wasteType'));
    }
    public function update(Request $request, WasteType $wasteType)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:waste_types,name,' . $wasteType->id,
            'status' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $wasteType->update([
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()->route('waste-types.index')
            ->with('success', 'Tullantı tipi uğurla yeniləndi');
    }
    public function destroy(WasteType $wasteType)
    {
        try {
            if ($wasteType->orders()->exists() || $wasteType->deliveries()->exists()) {
                return redirect()->back()
                    ->with('error', 'Bu tullantı tipi sifarişlər və ya çatdırılmalar ilə əlaqəlidir və silinə bilməz');
            }
            $wasteType->delete();
            return redirect()->route('waste-types.index')
                ->with('success', 'Tullantı tipi uğurla silindi');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }
    public function toggleStatus(WasteType $wasteType)
    {
        $wasteType->update([
            'status' => !$wasteType->status
        ]);

        return redirect()->back()
            ->with('success', 'Status uğurla dəyişdirildi');
    }
}
