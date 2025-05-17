<?php

namespace App\Enums;

enum SectionEnum: string
{   
    case BANNER="banner";
    case HOME_CHOOSE = "home_choose";
    case OVERVIEW = "overview";
    case MORE_GIVES_PURPOSE = "more_gives_purpose";
    case COMMERCIAL_CHOOSE = "commercial_choose";
    case JOIN_CHOOSE = "join_choose";
    case WHY_BUYING="why_buying";
    case WHY_SELLING= "why_selling";
    case COMMERCIAL_PROPERTIES= "commercial_properties";
    case JOIN_WHY = "join_why";
}
