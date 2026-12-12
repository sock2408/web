# Лабораторная работа №7

## Описание классов
В рамках работы были созданы два класса:
1. **`User`** (базовый класс) — содержит публичные свойства `$name`, `$login` и приватное `$password`. Имеет конструктор, метод `showInfo()` для вывода информации и деструктор.
2. **`SuperUser`** (наследник) — расширяет класс `User`, добавляет свойство `$role`. Переопределяет конструктор (с вызовом родительского) и метод `showInfo()`.

## Диаграмма классов
![Диаграмма классов](<a href="https://plantuml.apps.uni-hamburg.de/png/AqXCpavCJrLGSYmeY8bnpaaiBaujLbAevk9I089a45yXj3Yr22YY00NQUOcvgLOAnIL5cNdf2D6S_FJCF0nXtGAW2UNvHIbm6OIE-FZa_3oWQ6boYGQocJeAA6RfAA2ReOamepWZlzmpBorVGzDAeIm_CmNPz9HKgE78ShN8FWikBKWjGlTUKNvEAZLTgwE0R28XjqFTXt2PhcwD7JWAk6gv0000">Диаграмма классов</a>)
