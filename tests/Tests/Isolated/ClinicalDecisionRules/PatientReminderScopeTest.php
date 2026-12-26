<?php

/**
 * @package OpenEMR
 * @author Yezheng Li <16505983+yezhengli-Mr9@users.noreply.github.com>
 * @copyright Copyright (c) 2026 Yezheng Li <16505983+yezhengli-Mr9@users.noreply.github.com>
 * @license https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenEMR\Tests\Isolated\ClinicalDecisionRules;

use InvalidArgumentException;
use OpenEMR\ClinicalDecisionRules\PatientReminderScope;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PatientReminderScopeTest extends TestCase
{
    /**
     * @return array<string, array{mixed}>
     * @codeCoverageIgnore
     */
    public static function invalidPatientIdProvider(): array
    {
        return [
            'multiple patients' => ['1,2'],
            'non-numeric patient' => ['1 OR 1=1'],
            'array' => [[1, 2]],
            'zero' => [0],
            'negative' => [-1],
        ];
    }

    #[DataProvider('invalidPatientIdProvider')]
    public function testSinglePatientUpdatesRejectInvalidScope(mixed $patientId): void
    {
        $this->expectException(InvalidArgumentException::class);
        PatientReminderScope::validateSinglePatientId($patientId);
    }

    public function testArrayKeysDoNotBecomeNamedSqlBindArguments(): void
    {
        $binds = [];
        array_push($binds, ...PatientReminderScope::patientIds(['first' => 1, 'second' => 2]));
        self::assertSame([1, 2], $binds);
    }
}
