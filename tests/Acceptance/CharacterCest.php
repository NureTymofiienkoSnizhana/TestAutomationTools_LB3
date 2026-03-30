<?php
namespace Tests\Acceptance;

use Tests\Support\AcceptanceTester;

class CharacterCest
{
    public function _before(AcceptanceTester $I)
    {
        // Переходимо на головну сторінку перед кожним тестом
        $I->amOnPage('/');
    }

    public function checkElementsPresence(AcceptanceTester $I)
    {
        $I->wantTo('переконатися, що необхідні елементи присутні на сторінці');
        // Перевірка наявності заголовку
        $I->see('Character Stats Manager', 'h1');
        
        // Перевірка наявності полів введення
        $I->seeElement('input[name="stat_value"]');
        $I->seeElement('input[name="xp_value"]');
        
        // Перевірка наявності кнопки
        $I->seeElement('button[id="calculate_btn"]');
    }

    public function calculateScenario(AcceptanceTester $I)
    {
        $I->wantTo('успішно розрахувати модифікатор для значення 75');
        // Вводимо значення 75
        $I->fillField('stat_value', '75');
        
        // Натискаємо кнопку
        $I->click('Зробити розрахунок', '#calculate_btn');
        
        // Перевіряємо, що з'явився текст з результатом
        $I->see('Модифікатор: +10');
    }

    public function negativeScenario(AcceptanceTester $I)
    {
        $I->wantTo('перевірити відображення повідомлення про помилку при введенні 105');
        // Вводимо некоректне значення 105 (максимум 100)
        $I->fillField('stat_value', '105');
        
        // Натискаємо кнопку
        $I->click('Зробити розрахунок', '#calculate_btn');
        
        // Перевіряємо, що з'явилася помилка
        $I->see('Значення повинно бути від 1 до 100.', '#error_message');
    }
}
