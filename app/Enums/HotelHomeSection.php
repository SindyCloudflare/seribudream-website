<?php

namespace App\Enums;

enum HotelHomeSection: string
{
    case Hero = 'hero';
    case Experiences = 'experiences';
    case Story = 'story';
    case Features = 'features';
    case Offer = 'offer';
    case RoomsIntro = 'rooms_intro';

    public function label(): string
    {
        return match ($this) {
            self::Hero => 'Hero Slideshow',
            self::Experiences => 'Experiences Card',
            self::Story => 'Story Section',
            self::Features => 'Feature Item',
            self::Offer => 'Offer Section',
            self::RoomsIntro => 'Rooms Page Intro',
        };
    }
}
