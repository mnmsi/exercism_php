<?php

class PizzaPi
{
    public function calculateDoughRequirement($pizzas, $persons)
    {
        return $pizzas * (($persons * 20) + 200);
    }

    public function calculateSauceRequirement($pizzas, $canMl)
    {
        return $pizzas * 125 / $canMl;
    }

    public function calculateCheeseCubeCoverage($dimention, $thikness, $diameter)
    {
        return floor($dimention**3 / ($thikness * 3.1416 * $diameter));
    }

    public function calculateLeftOverSlices($pizzas, $persons)
    {
        return ($pizzas * 8) % $persons;
    }
}
