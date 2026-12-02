<?php

namespace Tests\Feature;

use App\Models\Producer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionArtifactsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /** AC8.1.1 */
    public function test_a_c8_1_1_partnership_proof_present(): void
    {
        $proofDir = base_path('docs/partnership-proof');
        $this->assertDirectoryExists($proofDir);

        $proofs = glob($proofDir.'/*-proof.md');
        $this->assertNotEmpty($proofs);

        $this->assertTrue(Producer::whereNotNull('partnership_proof_path')->exists());
    }

    /** AC8.1.2 */
    public function test_a_c8_1_2_evidence_export_is_anonymized(): void
    {
        $csv = (string) file_get_contents(base_path('docs/evidence/anonymized-orders.csv'));
        $lines = array_values(array_filter(explode("\n", trim($csv))));

        $this->assertGreaterThan(1, count($lines));

        foreach (array_slice($lines, 1) as $line) {
            $columns = str_getcsv($line);
            $this->assertSame('[anonymized]', $columns[1]);
            $this->assertSame('[anonymized]', $columns[2]);
        }

        $this->assertSame(0, preg_match('/\+?9715\d{8}/', $csv));
    }

    /** AC8.1.3 */
    public function test_a_c8_1_3_execution_record_and_demo_exist(): void
    {
        $execution = (string) file_get_contents(base_path('docs/Test_execution.md'));
        $this->assertStringContainsString('T-01', $execution);
        $this->assertStringContainsString('T-15', $execution);

        $this->assertFileExists(base_path('docs/Demo_script.md'));
    }
}
