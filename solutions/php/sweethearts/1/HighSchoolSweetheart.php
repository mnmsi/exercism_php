<?php

class HighSchoolSweetheart
{
    public function firstLetter(string $name): string
    {
        return substr(trim($name),0,1);
    }

    public function initial(string $name): string
    {
        return strtoupper($this->firstLetter($name) . '.');
    }

    public function initials(string $name): string
    {
        $result = [];
        $words = explode(' ', $name);

        foreach($words as $word) {
            array_push($result, $this->initial($word));
        }

        return implode(' ', $result);
    }

    public function pair(string $sweetheart_a, string $sweetheart_b): string
    {
        $initials1 =  $this->initials($sweetheart_a);
        $initials2 = $this->initials($sweetheart_b);
        // Combine initials
        $full = $initials1 . "  +  " . $initials2;

        // Create the heart shape dynamically with initials
        $heart = <<<EOD
     ******       ******
   **      **   **      **
 **         ** **         **
**            *            **
**                         **
**     $full     **
 **                       **
   **                   **
     **               **
       **           **
         **       **
           **   **
             ***
              *
EOD;

        return $heart;
    }
}