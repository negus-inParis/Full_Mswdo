<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Faced;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacedSearchAndSortTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $user = User::factory()->create();
        $this->actingAs($user);
    }

    public function test_default_sorting_is_id_asc()
    {
        $f1 = Faced::create($this->facedData(['last_name' => 'Abel', 'barangay' => 'Poblacion', 'monthly_income' => 1000]));
        $f2 = Faced::create($this->facedData(['last_name' => 'Baker', 'barangay' => 'Cogon', 'monthly_income' => 3000]));
        $f3 = Faced::create($this->facedData(['last_name' => 'Charlie', 'barangay' => 'Cabacnitan', 'monthly_income' => 2000]));

        $response = $this->get(route('faced.index'));
        $response->assertStatus(200);
        
        $families = $response->viewData('families');
        $this->assertEquals($f1->family_id, $families[0]->family_id);
        $this->assertEquals($f2->family_id, $families[1]->family_id);
        $this->assertEquals($f3->family_id, $families[2]->family_id);
    }

    public function test_sorting_by_various_fields()
    {
        $f1 = Faced::create($this->facedData(['last_name' => 'Abel', 'barangay' => 'Poblacion', 'monthly_income' => 1000]));
        $f2 = Faced::create($this->facedData(['last_name' => 'Baker', 'barangay' => 'Cogon', 'monthly_income' => 3000]));
        $f3 = Faced::create($this->facedData(['last_name' => 'Charlie', 'barangay' => 'Cabacnitan', 'monthly_income' => 2000]));

        // Name Ascending
        $response = $this->get(route('faced.index', ['sort' => 'name_asc']));
        $families = $response->viewData('families');
        $this->assertEquals('Abel', $families[0]->last_name);
        $this->assertEquals('Baker', $families[1]->last_name);
        $this->assertEquals('Charlie', $families[2]->last_name);

        // Name Descending
        $response = $this->get(route('faced.index', ['sort' => 'name_desc']));
        $families = $response->viewData('families');
        $this->assertEquals('Charlie', $families[0]->last_name);
        $this->assertEquals('Baker', $families[1]->last_name);
        $this->assertEquals('Abel', $families[2]->last_name);

        // Barangay Ascending
        $response = $this->get(route('faced.index', ['sort' => 'barangay_asc']));
        $families = $response->viewData('families');
        $this->assertEquals('Cabacnitan', $families[0]->barangay);
        $this->assertEquals('Cogon', $families[1]->barangay);
        $this->assertEquals('Poblacion', $families[2]->barangay);

        // Income Descending
        $response = $this->get(route('faced.index', ['sort' => 'income_desc']));
        $families = $response->viewData('families');
        $this->assertEquals(3000, (float)$families[0]->monthly_income);
        $this->assertEquals(2000, (float)$families[1]->monthly_income);
        $this->assertEquals(1000, (float)$families[2]->monthly_income);
    }

    public function test_robust_search_by_prefix_and_terms()
    {
        $f1 = Faced::create($this->facedData(['first_name' => 'John', 'last_name' => 'Doe']));
        $f2 = Faced::create($this->facedData(['first_name' => 'Jane', 'last_name' => 'Smith']));
        $f3 = Faced::create($this->facedData(['first_name' => 'Johnnie', 'last_name' => 'Walker']));

        // Search single term prefix
        $response = $this->get(route('faced.index', ['search' => 'Joh']));
        $families = $response->viewData('families');
        $this->assertCount(2, $families);
        $this->assertTrue($families->contains('family_id', $f1->family_id));
        $this->assertTrue($families->contains('family_id', $f3->family_id));

        // Search multi term prefix "Joh Doe"
        $response = $this->get(route('faced.index', ['search' => 'Joh Doe']));
        $families = $response->viewData('families');
        $this->assertCount(1, $families);
        $this->assertEquals($f1->family_id, $families[0]->family_id);

        // Search ID prefix/exact matching
        $response = $this->get(route('faced.index', ['search' => (string)$f2->family_id]));
        $families = $response->viewData('families');
        $this->assertCount(1, $families);
        $this->assertEquals($f2->family_id, $families[0]->family_id);
    }

    public function test_invalid_birthdate_is_rejected()
    {
        $invalidData = $this->facedData([
            'birthdate' => '10/40/1988'
        ]);

        $response = $this->post(route('faced.store'), $invalidData);
        $response->assertSessionHasErrors(['birthdate']);
    }

    public function test_invalid_member_birthdate_is_rejected()
    {
        $invalidData = $this->facedData([
            'members' => [
                [
                    'first_name' => 'Alice',
                    'last_name' => 'Smith',
                    'birthdate' => '12/45/1995'
                ]
            ]
        ]);

        $response = $this->post(route('faced.store'), $invalidData);
        $response->assertSessionHasErrors(['members.0.birthdate']);
    }

    private function facedData(array $overrides = []): array
    {
        return array_merge([
            'region' => 'Region VII',
            'province' => 'Bohol',
            'district' => '1st',
            'city_municipality' => 'Balilihan',
            'barangay' => 'Poblacion',
            'evacuation_center' => 'None',
            'last_name' => 'Smith',
            'first_name' => 'John',
            'sex' => 'Male',
            'civil_status' => 'Single',
        ], $overrides);
    }
}
