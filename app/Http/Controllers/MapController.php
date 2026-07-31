<?php

namespace App\Http\Controllers;

use App\Models\EvacuationSite;
use App\Models\Faced;
use App\Models\FacedMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    /**
     * Search the FACED registry and evacuation sites for map autocomplete.
     */
    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = [];

        // 1. Search Evacuation Sites
        $evacSites = EvacuationSite::where('name', 'like', "%{$q}%")
            ->orWhere('barangay', 'like', "%{$q}%")
            ->orWhere('type', 'like', "%{$q}%")
            ->limit(5)
            ->get();

        foreach ($evacSites as $site) {
            $results[] = [
                'type' => 'evacuation',
                'id' => $site->id,
                'title' => $site->name,
                'subtitle' => "Evacuation Site • {$site->type} • {$site->barangay}",
                'lat' => (float)$site->latitude,
                'lng' => (float)$site->longitude,
                'barangay' => $site->barangay
            ];
        }

        // 2. Search Barangays
        $barangaysList = ['Baucan Norte','Baucan Sur','Boctol','Boyog Norte','Boyog Proper','Boyog Sur','Cabad','Candasig','Cantalid','Cantomimbo','Cogon','Datag Norte','Datag Sur','Del Carmen Este (DCE)','Del Carmen Norte (DCN)','Del Carmen Sur (DCS)','Del Carmen Weste (DCW)','Del Rosario','Dorol','Haguilanan Grande','Hanopol Este','Hanopol Norte','Hanopol Weste','Magsija','Maslog','Sagasa','Sal-ing','San Isidro','San Roque','Santo Niño','Tagustusan'];
        
        $matchedBrgys = array_filter($barangaysList, function($b) use ($q) {
            return stripos($b, $q) !== false;
        });

        foreach ($matchedBrgys as $brgy) {
            $results[] = [
                'type' => 'barangay',
                'id' => $brgy,
                'title' => $brgy,
                'subtitle' => "Barangay of Balilihan",
                'barangay' => $brgy
            ];
        }

        // 3. Search Families (Family Head)
        $families = Faced::active()
            ->where(function($query) use ($q) {
                $query->where('first_name', 'like', "%{$q}%")
                      ->orWhere('last_name', 'like', "%{$q}%")
                      ->orWhere('middle_name', 'like', "%{$q}%")
                      ->orWhere('family_id', 'like', "%{$q}%");
            })
            ->limit(10)
            ->get();

        foreach ($families as $f) {
            $purokText = $f->purok ? "Purok {$f->purok}, " : "";
            $results[] = [
                'type' => 'family',
                'id' => $f->family_id,
                'title' => "{$f->last_name}, {$f->first_name}" . ($f->middle_name ? " {$f->middle_name}" : ""),
                'subtitle' => "Family Head • {$purokText}{$f->barangay}",
                'barangay' => $f->barangay
            ];
        }

        // 4. Search Family Members
        $members = FacedMember::whereHas('family', function($query) {
                $query->active();
            })
            ->where(function($query) use ($q) {
                $query->where('first_name', 'like', "%{$q}%")
                      ->orWhere('last_name', 'like', "%{$q}%")
                      ->orWhere('middle_name', 'like', "%{$q}%");
            })
            ->with(['family'])
            ->limit(10)
            ->get();

        foreach ($members as $m) {
            if ($m->family) {
                $results[] = [
                    'type' => 'member',
                    'id' => $m->family_id,
                    'title' => "{$m->last_name}, {$m->first_name}" . ($m->middle_name ? " {$m->middle_name}" : ""),
                    'subtitle' => "Member ({$m->relationship}) • Head: {$m->family->first_name} {$m->family->last_name} • {$m->family->barangay}",
                    'barangay' => $m->family->barangay
                ];
            }
        }

        return response()->json(array_slice($results, 0, 15));
    }

    /**
     * Show the interactive map page.
     */
    public function index()
    {
        // Aggregate family counts per barangay (single lightweight query)
        $barangayCounts = Faced::active()
            ->select('barangay', DB::raw('COUNT(*) as total'))
            ->whereNotNull('barangay')
            ->groupBy('barangay')
            ->pluck('total', 'barangay')
            ->toArray();

        // All evacuation sites
        $evacuationSites = EvacuationSite::orderBy('name')->get();

        // Summary stats
        $totalFamilies  = Faced::active()->count();
        $totalBarangays = count($barangayCounts);
        $totalEvacSites = $evacuationSites->count();
        $activeEvacSites = $evacuationSites->where('status', 'Active')->count();

        return view('map.index', compact(
            'barangayCounts',
            'evacuationSites',
            'totalFamilies',
            'totalBarangays',
            'totalEvacSites',
            'activeEvacSites'
        ));
    }

    /**
     * Store a new evacuation site (AJAX).
     */
    public function storeEvacuationSite(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'type'           => 'required|string|max:100',
            'barangay'       => 'required|string|max:255',
            'latitude'       => 'required|numeric|between:-90,90',
            'longitude'      => 'required|numeric|between:-180,180',
            'capacity'       => 'nullable|integer|min:0',
            'status'         => 'required|string|in:Active,Inactive,Under Repair,Full Capacity',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:500',
            'notes'          => 'nullable|string|max:1000',
        ]);

        $site = EvacuationSite::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Evacuation site added successfully.',
            'site'    => $site,
        ]);
    }

    /**
     * Update an existing evacuation site (AJAX).
     */
    public function updateEvacuationSite(Request $request, $id)
    {
        $site = EvacuationSite::findOrFail($id);

        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'type'           => 'required|string|max:100',
            'barangay'       => 'required|string|max:255',
            'latitude'       => 'required|numeric|between:-90,90',
            'longitude'      => 'required|numeric|between:-180,180',
            'capacity'       => 'nullable|integer|min:0',
            'status'         => 'required|string|in:Active,Inactive,Under Repair,Full Capacity',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:500',
            'notes'          => 'nullable|string|max:1000',
        ]);

        $site->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Evacuation site updated successfully.',
            'site'    => $site->fresh(),
        ]);
    }

    /**
     * Delete an evacuation site (AJAX).
     */
    public function destroyEvacuationSite($id)
    {
        $site = EvacuationSite::findOrFail($id);
        $site->delete();

        return response()->json([
            'success' => true,
            'message' => 'Evacuation site removed.',
        ]);
    }

    /**
     * Get FACED registry info for a specific barangay (AJAX).
     */
    public function barangayInfo($name)
    {
        $name = urldecode($name);

        // Families in this barangay with members eager-loaded
        $families = Faced::active()
            ->where('barangay', $name)
            ->with('members')
            ->orderBy('last_name')
            ->get();

        $totalFamilies = $families->count();
        $totalMembers = $families->sum(fn($f) => $f->members->count()) + $totalFamilies; // heads + members

        // Vulnerable counts
        $vuln_seniors = $families->sum(fn($f) => (int)$f->vuln_older_persons);
        $vuln_pregnant = $families->sum(fn($f) => (int)$f->vuln_pregnant_women);
        $vuln_lactating = $families->sum(fn($f) => (int)$f->vuln_lactating_women);
        $vuln_pwd = $families->sum(fn($f) => (int)$f->vuln_pwds_medical);
        $fourps = $families->where('is_4ps_beneficiary', true)->count();
        $ips = $families->where('is_ip', true)->count();

        // Build family list
        $familyList = $families->map(function($f) {
            return [
                'family_id' => $f->family_id,
                'head_name' => $f->full_name,
                'purok' => $f->purok,
                'members_count' => $f->members->count() + 1, // head + members
                'sex' => $f->sex,
                'contact' => $f->contact_primary,
                'is_4ps' => $f->is_4ps_beneficiary,
                'is_ip' => $f->is_ip,
            ];
        });

        return response()->json([
            'barangay' => $name,
            'total_families' => $totalFamilies,
            'total_individuals' => $totalMembers,
            'vuln_seniors' => $vuln_seniors,
            'vuln_pregnant' => $vuln_pregnant,
            'vuln_lactating' => $vuln_lactating,
            'vuln_pwd' => $vuln_pwd,
            'fourps' => $fourps,
            'ips' => $ips,
            'families' => $familyList,
        ]);
    }

    /**
     * Get FACED registry info for a specific family (AJAX).
     */
    public function familyInfo($id)
    {
        $family = Faced::active()
            ->where('family_id', $id)
            ->with('members')
            ->firstOrFail();

        return response()->json([
            'family_id' => $family->family_id,
            'head_name' => $family->full_name,
            'sex' => $family->sex,
            'purok' => $family->purok,
            'barangay' => $family->barangay,
            'is_4ps' => $family->is_4ps_beneficiary,
            'is_ip' => $family->is_ip,
            'contact_primary' => $family->contact_primary,
            'monthly_income' => $family->monthly_income,
            'members' => $family->members->map(function($m) {
                return [
                    'name' => "{$m->last_name}, {$m->first_name}" . ($m->middle_name ? " {$m->middle_name}" : ""),
                    'relationship' => $m->relationship,
                    'sex' => $m->sex,
                    'age' => $m->age,
                ];
            })
        ]);
    }
}

