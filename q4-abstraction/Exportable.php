<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 4: Abstraction
interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
