<?php
use PHPUnit\Framework\TestCase;
use App\CharacterManager;

class CharacterManagerTest extends TestCase
{
    private CharacterManager $manager;

    protected function setUp(): void
    {
        $this->manager = new CharacterManager();
    }

    /**
     * Позитивні сценарії: перевірка коректності модифікаторів для кожного класу еквівалентності.
     */
    public function testCalculateModifierPositiveScenarios()
    {
        $this->assertEquals(-5, $this->manager->calculateModifier(5)); // Клас 1-10
        $this->assertEquals(0, $this->manager->calculateModifier(30));  // Клас 11-50
        $this->assertEquals(10, $this->manager->calculateModifier(70)); // Клас 51-90
        $this->assertEquals(25, $this->manager->calculateModifier(95)); // Клас 91-100
    }

    /**
     * Граничні умови: значення 1, 10, 11, 50, 51, 90, 91, 100.
     *
     * @dataProvider boundaryConditionsProvider
     */
    public function testCalculateModifierBoundaryConditions(int $value, int $expectedModifier)
    {
        $this->assertEquals($expectedModifier, $this->manager->calculateModifier($value));
    }

    public static function boundaryConditionsProvider(): array
    {
        return [
            "boundary 1"   => [1, -5],
            "boundary 10"  => [10, -5],
            "boundary 11"  => [11, 0],
            "boundary 50"  => [50, 0],
            "boundary 51"  => [51, 10],
            "boundary 90"  => [90, 10],
            "boundary 91"  => [91, 25],
            "boundary 100" => [100, 25],
        ];
    }

    /**
     * Негативні сценарії: перевірка, що система видає виключення при некоректних вхідних даних.
     */
    public function testCalculateModifierThrowsExceptionOnNegativeValue()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->manager->calculateModifier(-5);
    }

    public function testCalculateModifierThrowsExceptionOnZero()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->manager->calculateModifier(0);
    }

    public function testCalculateModifierThrowsExceptionOnValueGreaterThan100()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->manager->calculateModifier(105);
    }

    /**
     * Тести для calculateLevel (Додатково)
     */
    public function testCalculateLevel()
    {
        $this->assertEquals(0, $this->manager->calculateLevel(500));
        $this->assertEquals(1, $this->manager->calculateLevel(1000));
        $this->assertEquals(2, $this->manager->calculateLevel(2500));
    }

    public function testCalculateLevelThrowsExceptionOnNegativeXp()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->manager->calculateLevel(-100);
    }
}
