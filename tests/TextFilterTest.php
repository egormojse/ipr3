<?php
// tests/TextFilterTest.php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/TextFilter.php';

class TextFilterTest extends TestCase
{
    private TextFilter $textFilter;

    /**
     * Инициализация перед каждым тестом
     */
    protected function setUp(): void
    {
        $this->textFilter = new TextFilter();
    }

    // ========== Тесты для filterBadWords ==========

    /**
     * Тест: Фильтрация одного плохого слова
     */
    public function testFilterSingleBadWord(): void
    {
        $text = "This is a badword in text";
        $badWords = ["badword"];
        
        $result = $this->textFilter->filterBadWords($text, $badWords);
        
        $this->assertEquals("This is a ******* in text", $result);
    }

    /**
     * Тест: Фильтрация нескольких плохих слов
     */
    public function testFilterMultipleBadWords(): void
    {
        $text = "Dont use spam or fool words here";
        $badWords = ["spam", "fool"];
        
        $result = $this->textFilter->filterBadWords($text, $badWords);
        
        $this->assertEquals("Dont use **** or **** words here", $result);
    }

    /**
     * Тест: Регистронезависимая фильтрация
     */
    public function testFilterBadWordsCaseInsensitive(): void
    {
        $text = "Bad BAD bAd words";
        $badWords = ["bad"];
        
        $result = $this->textFilter->filterBadWords($text, $badWords);
        
        $this->assertEquals("*** *** *** words", $result);
    }

    /**
     * Тест: Пустой текст
     */
    public function testFilterBadWordsEmptyText(): void
    {
        $text = "";
        $badWords = ["bad", "word"];
        
        $result = $this->textFilter->filterBadWords($text, $badWords);
        
        $this->assertEquals("", $result);
    }

    /**
     * Тест: Пустой список плохих слов
     */
    public function testFilterBadWordsEmptyList(): void
    {
        $text = "This is normal text";
        $badWords = [];
        
        $result = $this->textFilter->filterBadWords($text, $badWords);
        
        $this->assertEquals("This is normal text", $result);
    }

    /**
     * Тест: Текст без плохих слов
     */
    public function testFilterBadWordsNoMatches(): void
    {
        $text = "Clean and nice text";
        $badWords = ["bad", "ugly"];
        
        $result = $this->textFilter->filterBadWords($text, $badWords);
        
        $this->assertEquals("Clean and nice text", $result);
    }

    /**
     * Тест: Повторяющиеся плохие слова
     */
    public function testFilterBadWordsRepeated(): void
    {
        $text = "bad bad bad";
        $badWords = ["bad"];
        
        $result = $this->textFilter->filterBadWords($text, $badWords);
        
        $this->assertEquals("*** *** ***", $result);
    }

    // ========== Тесты для censorEmail ==========

    /**
     * Тест: Цензурирование одного email
     */
    public function testCensorSingleEmail(): void
    {
        $text = "Contact me at user@example.com";
        
        $result = $this->textFilter->censorEmail($text);
        
        $this->assertEquals("Contact me at u**r@example.com", $result);
    }

    /**
     * Тест: Цензурирование нескольких email
     */
    public function testCensorMultipleEmails(): void
    {
        $text = "Email john@test.com or jane@domain.org";
        
        $result = $this->textFilter->censorEmail($text);
        
        $this->assertEquals("Email j**n@test.com or j**e@domain.org", $result);
    }

    /**
     * Тест: Короткий email (2 символа в локальной части)
     */
    public function testCensorShortEmail(): void
    {
        $text = "Short email: ab@test.com";
        
        $result = $this->textFilter->censorEmail($text);
        
        $this->assertEquals("Short email: a*@test.com", $result);
    }

    /**
     * Тест: Длинный email
     */
    public function testCensorLongEmail(): void
    {
        $text = "My email is verylongemail@example.com";
        
        $result = $this->textFilter->censorEmail($text);
        
        $this->assertEquals("My email is v***********l@example.com", $result);
    }

    /**
     * Тест: Пустой текст
     */
    public function testCensorEmailEmptyText(): void
    {
        $text = "";
        
        $result = $this->textFilter->censorEmail($text);
        
        $this->assertEquals("", $result);
    }

    /**
     * Тест: Текст без email
     */
    public function testCensorEmailNoEmail(): void
    {
        $text = "This text has no email addresses";
        
        $result = $this->textFilter->censorEmail($text);
        
        $this->assertEquals("This text has no email addresses", $result);
    }

    /**
     * Тест: Email с точками и дефисами
     */
    public function testCensorEmailWithSpecialChars(): void
    {
        $text = "Email: john.doe-test@my-domain.co.uk";
        
        $result = $this->textFilter->censorEmail($text);
        
        $this->assertTrue(strpos($result, 'j*') === 7);
        $this->assertTrue(strpos($result, '@my-domain.co.uk') !== false);
    }

    /**
     * Тест: Комбинированный - фильтрация и цензура
     */
    public function testCombinedFiltering(): void
    {
        $text = "Send spam to bad@example.com";
        $badWords = ["spam"];
        
        $filtered = $this->textFilter->filterBadWords($text, $badWords);
        $censored = $this->textFilter->censorEmail($filtered);
        
        $this->assertEquals("Send **** to b*d@example.com", $censored);
    }
}