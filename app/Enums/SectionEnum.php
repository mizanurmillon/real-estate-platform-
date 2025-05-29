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

    case JOIN_MISSION = "join_mission";
    case JOIN_MISSIONS = "join_missions";

    case UNITED_REAL_STATE_INTRODUCES = "united_real_state_introduces";

    case UNITED_REAL_STATE_INTRODUCE = "united_real_state_introduce";
    case UNITED_REAL_STATE_LEADER = "united_real_state_leader";
    case ABOUT_MORE_GIVES="about_more_gives";
    case CONTACT_CONTENT = "contact_content";

    case MORE_GIVES_CONTACT = "more_gives_contact";
    case JOINS_WHY = "joins_why";
}
