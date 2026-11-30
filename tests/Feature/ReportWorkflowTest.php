<?php

namespace Tests\Feature;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Municipality;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_form_lists_civic_issue_categories(): void
    {
        Municipality::factory()->create(['name' => 'Prizren']);

        $response = $this->get(route('reports.create'));

        $response->assertOk()
            ->assertSee('Gropë në rrugë')
            ->assertSee('Siguria në trafik')
            ->assertSee('Prizren')
            ->assertSee('id="report-map"', false)
            ->assertSee('id="use-current-location"', false)
            ->assertSee('data-mobile-navigation-dock', false)
            ->assertDontSee('data-nav-toggle', false);
    }

    public function test_citizen_can_submit_and_view_a_report(): void
    {
        $municipality = Municipality::factory()->create(['name' => 'Prizren']);

        $response = $this->post(route('reports.store'), [
            'category' => ReportCategory::Pothole->value,
            'title' => 'Gropë pranë shkollës',
            'description' => 'Rruga është dëmtuar dhe rrezikon këmbësorët çdo ditë.',
            'address' => 'Rruga e Dëshmorëve, Prishtinë',
            'municipality_id' => $municipality->id,
            'latitude' => '42.6629',
            'longitude' => '21.1655',
        ]);

        $report = Report::query()->sole();

        $response->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('status', 'Raportimi u dërgua me sukses.');
        $this->assertSame(ReportCategory::Pothole, $report->category);
        $this->assertSame(ReportStatus::Submitted, $report->status);
        $this->assertSame($municipality->id, $report->municipality_id);

        $this->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Gropë pranë shkollës')
            ->assertSee('Rruga e Dëshmorëve, Prishtinë')
            ->assertSee('Prizren')
            ->assertSee('data-toast-type="success"', false)
            ->assertSee('Raportimi u dërgua me sukses.')
            ->assertSee('id="report-location-map"', false)
            ->assertSee('marker=42.6629000,21.1655000', false);
    }

    public function test_report_without_coordinates_does_not_render_an_empty_map(): void
    {
        $report = Report::factory()->create([
            'latitude' => null,
            'longitude' => null,
        ]);

        $this->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee($report->address)
            ->assertDontSee('id="report-location-map"', false);
    }

    public function test_invalid_category_and_incomplete_coordinates_are_rejected(): void
    {
        $response = $this->from(route('reports.create'))->post(route('reports.store'), [
            'category' => 'unknown',
            'title' => 'Gropë pranë shkollës',
            'description' => 'Rruga është dëmtuar dhe rrezikon këmbësorët çdo ditë.',
            'address' => 'Rruga e Dëshmorëve, Prishtinë',
            'municipality_id' => 999,
            'latitude' => '42.6629',
        ]);

        $response->assertRedirect(route('reports.create'))
            ->assertSessionHasErrors([
                'category' => 'Kategoria e zgjedhur nuk është e vlefshme.',
                'municipality_id' => __('reports.validation.municipality_exists'),
                'longitude' => 'Plotësoni të dy koordinatat ose lërini bosh.',
            ]);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_report_requires_its_core_fields(): void
    {
        $response = $this->from(route('reports.create'))
            ->post(route('reports.store'), []);

        $response->assertRedirect(route('reports.create'))
            ->assertSessionHasErrors([
                'category' => 'Zgjidhni kategorinë e raportimit.',
                'title' => 'Shkruani titullin e raportimit.',
                'description' => 'Përshkruani problemin.',
                'address' => 'Shkruani vendndodhjen e problemit.',
            ]);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_report_rejects_coordinates_outside_geographic_bounds(): void
    {
        $response = $this->from(route('reports.create'))->post(route('reports.store'), [
            'category' => ReportCategory::Pothole->value,
            'title' => 'Gropë pranë shkollës',
            'description' => 'Rruga është dëmtuar dhe rrezikon këmbësorët çdo ditë.',
            'address' => 'Rruga e Dëshmorëve, Prishtinë',
            'latitude' => '91',
            'longitude' => '181',
        ]);

        $response->assertRedirect(route('reports.create'))
            ->assertSessionHasErrors([
                'latitude' => 'Gjerësia gjeografike duhet të jetë mes -90 dhe 90.',
                'longitude' => 'Gjatësia gjeografike duhet të jetë mes -180 dhe 180.',
            ]);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_report_details_escape_user_provided_content(): void
    {
        $report = Report::factory()->create([
            'title' => '<script>alert(1)</script>',
            'description' => '<script>alert(1)</script>',
        ]);

        $this->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_report_list_displays_saved_reports(): void
    {
        $report = Report::factory()->create([
            'title' => 'Ndriçim i dëmtuar në lagje',
        ]);

        $this->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Ndriçim i dëmtuar në lagje')
            ->assertSee(route('reports.show', $report));
    }
}
