<?php
// Name: Asantewaa Benedicta Addae | Student ID: 22457122 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
