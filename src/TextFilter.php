<?php
// src/TextFilter.php

class TextFilter
{
    /**
     * Фильтрует плохие слова в тексте, заменяя их на звездочки
     * 
     * @param string $text Исходный текст
     * @param array $badWordsList Список запрещенных слов
     * @return string Отфильтрованный текст
     */
    public function filterBadWords(string $text, array $badWordsList): string
    {
        if (empty($text)) {
            return $text;
        }

        if (empty($badWordsList)) {
            return $text;
        }

        $filteredText = $text;
        
        foreach ($badWordsList as $badWord) {
            if (empty($badWord)) {
                continue;
            }
            
            $replacement = str_repeat('*', mb_strlen($badWord));
            $filteredText = str_ireplace($badWord, $replacement, $filteredText);
        }
        
        return $filteredText;
    }

    /**
     * Цензурирует email адреса в тексте
     * Скрывает часть email между @ и доменом
     * 
     * @param string $text Текст с email адресами
     * @return string Текст с замаскированными email
     */
    public function censorEmail(string $text): string
    {
        if (empty($text)) {
            return $text;
        }

        // Паттерн для поиска email
        $pattern = '/([a-zA-Z0-9._%+-]+)@([a-zA-Z0-9.-]+\.[a-zA-Z]{2,})/';
        
        $censoredText = preg_replace_callback($pattern, function($matches) {
            $localPart = $matches[1];
            $domain = $matches[2];
            
            // Оставляем первый и последний символ локальной части
            if (strlen($localPart) <= 2) {
                $censored = $localPart[0] . '*';
            } else {
                $censored = $localPart[0] . str_repeat('*', strlen($localPart) - 2) . $localPart[strlen($localPart) - 1];
            }
            
            return $censored . '@' . $domain;
        }, $text);
        
        return $censoredText;
    }
}