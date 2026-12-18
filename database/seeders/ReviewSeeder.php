<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            [
                'author_name' => 'Annriya Joji',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://www.icajobguarantee.com/public/upload/2025-11-17/1-annriya-joji.webp',
                'rating' => 5.0,
                'relative_time_description' => '2 weeks ago',
                'review_time' => now()->subWeeks(2),
                'badge' => 'Verified Student · Placed at ICICI Bank',
                'course_tag' => 'CIA (Certified Industrial Accountant)',
                'review_text' => 'Joining ICA Edu Skills was the best decision for my career. The CIA course curriculum is 90% practical with real company vouchers and live simulation software. The faculty explained GST portal filing and TallyPrime with immense patience. Within 10 days of completing the course, the placement cell arranged interview calls and I secured my placement at ICICI Bank! Huge thanks to the mentors.',
                'comment' => 'Joining ICA Edu Skills was the best decision for my career. The CIA course curriculum is 90% practical with real company vouchers and live simulation software. The faculty explained GST portal filing and TallyPrime with immense patience. Within 10 days of completing the course, the placement cell arranged interview calls and I secured my placement at ICICI Bank! Huge thanks to the mentors.',
                'images' => [
                    'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=700&q=80',
                    'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 19,
                'response_from_owner' => 'Congratulations Annriya on joining ICICI Bank! We are extremely proud of your hard work and dedication. Wishing you immense success in your banking & finance career!',
                'response_time' => now()->subWeeks(2)->addHours(4),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
            [
                'author_name' => 'Nilanjan Maiti',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://www.icajobguarantee.com/public/upload/2025-11-18/nilanjan-maiti.webp',
                'rating' => 5.0,
                'relative_time_description' => '3 weeks ago',
                'review_time' => now()->subWeeks(3),
                'badge' => 'Local Guide · 14 reviews · Placed at Bandhan Bank',
                'course_tag' => 'Banking & Applied Accounting',
                'review_text' => 'Top institute for practical accounts in India! I came from a non-commerce stream and was nervous initially, but the trainers at ICA broke down balance sheets, TDS filing, and journal entries step-by-step. The mock interview sessions and corporate grooming transformed my confidence. Placed successfully at Bandhan Bank!',
                'comment' => 'Top institute for practical accounts in India! I came from a non-commerce stream and was nervous initially, but the trainers at ICA broke down balance sheets, TDS filing, and journal entries step-by-step. The mock interview sessions and corporate grooming transformed my confidence. Placed successfully at Bandhan Bank!',
                'images' => [
                    'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 14,
                'response_from_owner' => 'Thank you Nilanjan! Going from non-commerce to a banking professional proves your determination. All the best at Bandhan Bank!',
                'response_time' => now()->subWeeks(3)->addHours(2),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
            [
                'author_name' => 'Shreyasi Manna',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://www.icajobguarantee.com/public/upload/2026-03-10/shreyasi-manna.webp',
                'rating' => 5.0,
                'relative_time_description' => 'a month ago',
                'review_time' => now()->subMonth(),
                'badge' => 'Verified Student · Placed at HDFC Bank',
                'course_tag' => 'CIA Accounting & Taxation',
                'review_text' => 'The SAP FICO and Advanced Excel modules at ICA are truly industry-standard. We worked on live financial scenarios, pivot tables, XLOOKUP, and enterprise ERP ledgers. The placement team supported me until I cracked my offer at HDFC Bank with a great starting package. Thank you ICA Edu Skills!',
                'comment' => 'The SAP FICO and Advanced Excel modules at ICA are truly industry-standard. We worked on live financial scenarios, pivot tables, XLOOKUP, and enterprise ERP ledgers. The placement team supported me until I cracked my offer at HDFC Bank with a great starting package. Thank you ICA Edu Skills!',
                'images' => [
                    'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=700&q=80',
                    'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 22,
                'response_from_owner' => 'Thank you Shreyasi! Keep excelling in your corporate journey at HDFC Bank. ICA will always celebrate your success!',
                'response_time' => now()->subMonth()->addHours(6),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
            [
                'author_name' => 'Anish Chatterjee',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://www.icajobguarantee.com/public/upload/2025-10-13/anish-chatterjee.webp',
                'rating' => 5.0,
                'relative_time_description' => 'a month ago',
                'review_time' => now()->subMonth(),
                'badge' => 'Local Guide · 22 reviews · Placed at Capgemini',
                'course_tag' => 'SAP FICO ERP & Business Accounting',
                'review_text' => '5 stars without any doubt! Joined for the SAP FICO course and it exceeded every expectation. Practical server access, real case studies, and faculty who are practicing CAs and industry experts. The 100% placement assistance is real—they scheduled multiple campus drives. Landed my role at Capgemini within 2 weeks of finishing!',
                'comment' => '5 stars without any doubt! Joined for the SAP FICO course and it exceeded every expectation. Practical server access, real case studies, and faculty who are practicing CAs and industry experts. The 100% placement assistance is real—they scheduled multiple campus drives. Landed my role at Capgemini within 2 weeks of finishing!',
                'images' => [
                    'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 31,
                'response_from_owner' => 'Fantastic achievement Anish! Capgemini is an incredible organization, and we are so proud of your milestone!',
                'response_time' => now()->subMonth()->addDay(),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
            [
                'author_name' => 'Sonam Kumari',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://www.icajobguarantee.com/public/upload/2024-07-06/sonam-kumari.webp',
                'rating' => 5.0,
                'relative_time_description' => '2 months ago',
                'review_time' => now()->subMonths(2),
                'badge' => 'Verified Student · Placed at TCS',
                'course_tag' => 'Advanced Excel & MIS Reporting',
                'review_text' => 'The Advanced Excel & Business Analytics training here gave me the exact skills companies test for. Automating financial reports with formulas and dynamic dashboards gave me a massive edge in the interview. Placed at TCS in their finance operations team! Best investment for career growth.',
                'comment' => 'The Advanced Excel & Business Analytics training here gave me the exact skills companies test for. Automating financial reports with formulas and dynamic dashboards gave me a massive edge in the interview. Placed at TCS in their finance operations team! Best investment for career growth.',
                'images' => [
                    'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 17,
                'response_from_owner' => 'Thank you Sonam! We are delighted by your success at Tata Consultancy Services. Keep aiming high!',
                'response_time' => now()->subMonths(2)->addHours(5),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
            [
                'author_name' => 'Ankita Parvin More',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://www.icajobguarantee.com/public/upload/2025-05-08/ankita-parvin-more.webp',
                'rating' => 5.0,
                'relative_time_description' => '2 months ago',
                'review_time' => now()->subMonths(2),
                'badge' => 'Verified Student · Placed at Larsen & Toubro',
                'course_tag' => 'Complete CIA Plus Course',
                'review_text' => 'ICA is the number 1 institute for accounts and finance in India. Hands-on practical lab experience on GST portal filing, e-invoicing, TDS calculation, and TallyPrime. I got placed in Larsen & Toubro right after completing my modules. The ATJ (Any Time Job) card gives lifelong placement security!',
                'comment' => 'ICA is the number 1 institute for accounts and finance in India. Hands-on practical lab experience on GST portal filing, e-invoicing, TDS calculation, and TallyPrime. I got placed in Larsen & Toubro right after completing my modules. The ATJ (Any Time Job) card gives lifelong placement security!',
                'images' => [
                    'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=700&q=80',
                    'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 28,
                'response_from_owner' => 'Congratulations Ankita! Being selected at L&T is a testimony to your skill and persistence. Wishing you all the success!',
                'response_time' => now()->subMonths(2)->addHours(8),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
            [
                'author_name' => 'Rahul Sengupta',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80',
                'rating' => 5.0,
                'relative_time_description' => '3 months ago',
                'review_time' => now()->subMonths(3),
                'badge' => 'Local Guide · 31 reviews · Placed at PwC',
                'course_tag' => 'GST & Direct Taxation',
                'review_text' => 'I was working in a small firm with stagnant growth. Took the GST & Direct Taxation executive program at ICA weekend batch. The faculty is top-notch, sharing actual CA audit scenarios and litigation case laws. Got placed at PwC within a month with a 70% salary hike! The practical exposure makes all the difference.',
                'comment' => 'I was working in a small firm with stagnant growth. Took the GST & Direct Taxation executive program at ICA weekend batch. The faculty is top-notch, sharing actual CA audit scenarios and litigation case laws. Got placed at PwC within a month with a 70% salary hike! The practical exposure makes all the difference.',
                'images' => [
                    'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 38,
                'response_from_owner' => 'Thank you Rahul! A 70% hike and joining a Big 4 like PwC is a huge milestone. Congratulations from all of us at ICA!',
                'response_time' => now()->subMonths(3)->addDay(),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
            [
                'author_name' => 'Pooja Banerjee',
                'author_url' => 'https://maps.google.com',
                'profile_photo_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80',
                'rating' => 5.0,
                'relative_time_description' => '3 months ago',
                'review_time' => now()->subMonths(3),
                'badge' => 'Verified Student · Placed at Cognizant',
                'course_tag' => 'TallyPrime & Corporate Grooming',
                'review_text' => 'The 1-on-1 attention from mentors and dedicated lab assistance make ICA the best institute. Even during mock interviews, the HR team pointed out where I needed improvement and helped me polish my technical answers. Landed my dream job at Cognizant as an Accounts Executive. 100% genuine placement support!',
                'comment' => 'The 1-on-1 attention from mentors and dedicated lab assistance make ICA the best institute. Even during mock interviews, the HR team pointed out where I needed improvement and helped me polish my technical answers. Landed my dream job at Cognizant as an Accounts Executive. 100% genuine placement support!',
                'images' => [
                    'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=700&q=80',
                ],
                'likes_count' => 25,
                'response_from_owner' => 'Thank you Pooja! Your placement at Cognizant makes the entire ICA family proud. Shine bright in your career!',
                'response_time' => now()->subMonths(3)->addHours(3),
                'source' => 'google',
                'is_featured' => true,
                'status' => 1,
            ],
        ];

        foreach ($reviews as $revData) {
            Review::updateOrCreate(
                ['author_name' => $revData['author_name'], 'course_tag' => $revData['course_tag']],
                $revData
            );
        }
    }
}

