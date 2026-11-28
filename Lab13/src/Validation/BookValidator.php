<?php
declare(strict_types=1);

namespace App\Validation;

final class BookValidator
{
    public static function validate(array $input): array
    {
        $errors = [];
        $isbn   = trim((string)($input['isbn'] ?? ''));
        $title  = trim((string)($input['title'] ?? ''));
        $author = trim((string)($input['author'] ?? ''));
        $copies = $input['copies'] ?? '';

        if ($isbn === '' || mb_strlen($isbn) > 20) {
            $errors['isbn'] = 'ISBN обязателен (от 1 до 20 символов).';
        }
        if ($title === '' || mb_strlen($title) > 180) {
            $errors['title'] = 'Название книги обязательно (от 1 до 180 символов).';
        }
        if ($author === '' || mb_strlen($author) > 120) {
            $errors['author'] = 'Автор обязателен (от 1 до 120 символов).';
        }
        if ($copies === '' || !is_numeric($copies) || (int)$copies < 0 || (string)(int)$copies !== trim((string)$copies)) {
            $errors['copies'] = 'Количество экземпляров должно быть целым числом >= 0.';
        }

        return [
            $errors,
            [
                'isbn'   => $isbn,
                'title'  => $title,
                'author' => $author,
                'copies' => is_numeric($copies) ? (int)$copies : 0,
            ]
        ];
    }
}
