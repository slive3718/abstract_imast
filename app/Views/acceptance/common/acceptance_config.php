<?php

if (!function_exists('acceptance_event')) {
    function acceptance_event(): array
    {
        return [
            'acceptance_welcome_message_invited_faculty' => 'It is the distinct pleasure of the Scoliosis Research Society to invite you to join the faculty at the 34th International Meeting on Advanced Spine Techniques (IMAST), scheduled for April 7-9, 2027 in Copenhagen, Denmark.', // string: Welcome message for acceptance
            'acceptance_welcome_message_invited_presentation' => 'It is the distinct pleasure of the Scoliosis Research Society to invite you to join the faculty at the 34th International Meeting on Advanced Spine Techniques (IMAST), scheduled for April 7-9, 2027 in Copenhagen, Denmark.', // string: Welcome message for acceptance
            'acceptance_welcome_message_moderator' => 'It is the distinct pleasure of the Scoliosis Research Society to invite you to moderate at the 34th International Meeting on Advanced Spine Techniques (IMAST), scheduled for April 7-9, 2027 in Copenhagen, Denmark.', // string: Welcome message for acceptance
            'acceptance_welcome_message' => 'It is the distinct pleasure of the Scoliosis Research Society to invite you to present your abstract at the 34th International Meeting on Advanced Spine Techniques (IMAST), scheduled for April 7-9, 2027 in Copenhagen, Denmark.', // string: Welcome message for acceptance
            'ordinal' => '34th', // string: Ordinal meeting number
            'name' => 'International Meeting on Advanced Spine Techniques', // string: Full meeting name
            'short_name' => 'IMAST', // string: Meeting abbreviation
            'dates' => 'April 7-9, 2027', // string: Display date range
            'city' => 'Copenhagen', // string: Meeting city
            'country' => 'Denmark', // string: Meeting country
            'website' => 'https://www.srs.org/Meetings-Conferences/IMAST/IMAST2027', // string: Full URL
            'disclosure_due' => 'January 8, 2027', // string: Date format (Month D, YYYY)
            'license_due' => 'January 8, 2027', // string: Date format (Month D, YYYY)
            'manuscript_due' => 'March 17, 2027', // string: Date format (Month D, YYYY)
            'impact_statement_due' => 'March 17, 2027', // string: Date format (Month D, YYYY)
            'celebration_date' => 'Friday, April 9, 2027', // string: Date format (Weekday, Month D, YYYY)
            'celebration_time' => '17:30-19:00', // string: Military time range (HH:MM-HH:MM)
            'registration_opens' => 'December 1, 2026', // string: Date format (Month D, YYYY)
            'acceptance_option_yes' => 'Yes, I confirm my participation, for this assignment, at the 34th International Meeting on Advanced Spine Techniques (IMAST) in Copenhagen, Denmark, April 7-9, 2027.', // string: Positive acceptance confirmation
            'acceptance_option_no' => 'No, I am unable to participate in this assignment at the 34th International Meeting on Advanced Spine Techniques (IMAST) in Copenhagen, Denmark, April 7-9, 2027.', // string: Negative acceptance confirmation
            'impact_statement_checkbox' => 'I understand that I must upload my Impact Statement to the SRS by March 17, 2027.', // string: Impact statement acknowledgment
            'non_exclusive_checkbox' => 'I understand that my abstract may be published in the SRS Abstract Supplement and/or other SRS publications, and that I may be asked to present my abstract at other SRS meetings.', // string: Non-exclusive publication acknowledgment
            'travel_expense' => 'For the 34th International Meeting on Advanced Spine Techniques (IMAST), scheduled for April 7-9, 2027 in Copenhagen, Denmark, faculty are responsible for their own travel, housing, and social event add-on costs.', // string: Travel and expense acknowledgment
        ];
    }
}