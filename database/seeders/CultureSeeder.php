<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The dead are guests'],
            [
                'title' => 'The dead are guests',
                'happened_on' => 'An ofrenda',
                'place' => 'A Mexican house',
                'summary' => 'You do not rearrange the photograph. You do not joke about the skull sugar if the host is not joking.',
                'practice' => 'Bring flowers if you were invited. Come on time.',
                'source' => 'House custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Posadas'],
            [
                'title' => 'Posadas',
                'happened_on' => '16–24 December',
                'place' => 'Mexico',
                'summary' => 'Nine nights of the journey to Bethlehem, with a song at the door.',
                'practice' => 'The song is the point. Learn the year\'s verses from the parish.',
                'source' => 'Parish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alebrije and barro negro'],
            [
                'title' => 'Alebrije and barro negro',
                'happened_on' => 'Two workshops',
                'place' => 'Oaxaca and wider Mexico',
                'summary' => 'Painted fantastical animals and black clay are different towns\' work.',
                'practice' => 'Name the town.',
                'source' => 'Craft towns',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A compadre'],
            [
                'title' => 'A compadre',
                'happened_on' => 'Godparent ties',
                'place' => 'Latin Catholic families',
                'summary' => 'Compadrazgo ties families beyond blood. A tree that only draws blood misses the room.',
                'practice' => 'Ask who counts as family before you draw the box.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A temazcal is a rite'],
            [
                'title' => 'A temazcal is a rite',
                'happened_on' => 'Not a spa voucher',
                'place' => 'Mesoamerican practice',
                'summary' => 'A sweat lodge has a guide and a community. A hotel steam room is not the same.',
                'practice' => 'This desk does not book a ceremony or give a treatment.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Muertos'],
            [
                'title' => 'Día de Muertos',
                'happened_on' => '1–2 November',
                'place' => 'Mexico',
                'summary' => 'Ofrendas at home and in the cemetery. 1 November is often for children, 2 November for adults. The mix is the family\'s.',
                'practice' => 'Marigold, water, salt, and the food the dead person liked. It is not Halloween.',
                'source' => 'Mexican public custom',
            ]
        );
    }
}
