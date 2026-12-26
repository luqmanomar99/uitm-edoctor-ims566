<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\ContentCategory;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (students, medical staff, and admin)
        $student1 = User::create([
            'uitm_id' => '2024102030',
            'full_name' => 'Ahmad Daniel Bin Rosli',
            'email' => 'daniel.rosli@uitm.edu.my',
            'password' => Hash::make('uitm1234'),
            'phone' => '012-3456781',
            'faculty' => 'College of Computing, Informatics and Mathematics',
            'role' => 'student',
            'is_first_login' => false,
            'activated_at' => now()->subDays(10),
        ]);

        $student2 = User::create([
            'uitm_id' => '2024304050',
            'full_name' => 'Nurul Izzah Binti Azman',
            'email' => 'izzah.azman@uitm.edu.my',
            'password' => Hash::make('uitm1234'),
            'phone' => '013-5567892',
            'faculty' => 'Faculty of Business and Management',
            'role' => 'student',
            'is_first_login' => false,
            'activated_at' => now()->subDays(8),
        ]);

        // Account marked for first-time login activation
        $student3 = User::create([
            'uitm_id' => '2024506070',
            'full_name' => 'Muhammad Hafiz Bin Razak',
            'email' => 'hafiz.razak@uitm.edu.my',
            'password' => Hash::make('temp1234'),
            'phone' => '019-2234455',
            'faculty' => 'Faculty of Mechanical Engineering',
            'role' => 'student',
            'is_first_login' => true,
            'activated_at' => null,
        ]);

        $student4 = User::create([
            'uitm_id' => '2024708090',
            'full_name' => 'Tan Wei Ming',
            'email' => 'weiming.tan@uitm.edu.my',
            'password' => Hash::make('uitm1234'),
            'phone' => '016-7788990',
            'faculty' => 'Faculty of Applied Sciences',
            'role' => 'student',
            'is_first_login' => false,
            'activated_at' => now()->subDays(3),
        ]);

        $doctor = User::create([
            'uitm_id' => 'DR1001',
            'full_name' => 'Dr. Aina Sofea Binti Hassan',
            'email' => 'aina.hassan@uitm.edu.my',
            'password' => Hash::make('uitm1234'),
            'phone' => '03-55442001',
            'faculty' => 'Pusat Kesihatan UiTM',
            'role' => 'doctor',
            'specialty_title' => 'Medical Officer',
            'is_first_login' => false,
            'activated_at' => now()->subDays(30),
        ]);

        $counselor = User::create([
            'uitm_id' => 'CS2001',
            'full_name' => 'Encik Amirul Hakim Bin Yusof',
            'email' => 'amirul.yusof@uitm.edu.my',
            'password' => Hash::make('uitm1234'),
            'phone' => '03-55442002',
            'faculty' => 'Pusat Kesihatan UiTM',
            'role' => 'counselor',
            'specialty_title' => 'Student Counselor',
            'is_first_login' => false,
            'activated_at' => now()->subDays(30),
        ]);

        $quitOfficer = User::create([
            'uitm_id' => 'QS3001',
            'full_name' => 'Puan Farah Nabila Binti Ismail',
            'email' => 'farah.ismail@uitm.edu.my',
            'password' => Hash::make('uitm1234'),
            'phone' => '03-55442003',
            'faculty' => 'Pusat Kesihatan UiTM',
            'role' => 'quit_consultant',
            'specialty_title' => 'Quit Smoking & Vape Officer',
            'is_first_login' => false,
            'activated_at' => now()->subDays(30),
        ]);

        $admin = User::create([
            'uitm_id' => 'AD9001',
            'full_name' => 'Encik Razif Bin Kamal',
            'email' => 'razif.kamal@uitm.edu.my',
            'password' => Hash::make('uitm1234'),
            'phone' => '03-55442010',
            'faculty' => 'Pusat Kesihatan UiTM',
            'role' => 'admin',
            'specialty_title' => 'Clinic Portal Administrator',
            'is_first_login' => false,
            'activated_at' => now()->subDays(30),
        ]);

        // 2. Seed Content Categories (3NF)
        $catClinicNotice = ContentCategory::create([
            'name' => 'Clinic Notice',
            'slug' => 'clinic-notice',
            'description' => 'Important updates and notices from the campus clinic.',
        ]);

        $catHours = ContentCategory::create([
            'name' => 'Operating Hours',
            'slug' => 'operating-hours',
            'description' => 'Schedule updates for medical and dental clinic services.',
        ]);

        $catHealth = ContentCategory::create([
            'name' => 'General Health',
            'slug' => 'general-health',
            'description' => 'Simple guides for common student sickness and self-care.',
        ]);

        $catMental = ContentCategory::create([
            'name' => 'Mental Wellness',
            'slug' => 'mental-wellness',
            'description' => 'Tips to handle exam stress, sleep, and daily balance.',
        ]);

        $catQuit = ContentCategory::create([
            'name' => 'Quit Smoking & Vape',
            'slug' => 'quit-smoking-vape',
            'description' => 'Support tips to stop smoking or vaping step by step.',
        ]);

        $catNutrition = ContentCategory::create([
            'name' => 'Nutrition & Lifestyle',
            'slug' => 'nutrition-lifestyle',
            'description' => 'Healthy food habits and staying active on campus.',
        ]);

        // 3. Seed Basic Clinic Medicines (16 common medicines)
        $medParacetamol = Medicine::create([
            'medicine_code' => 'MED001',
            'medicine_name' => 'Paracetamol 500mg',
            'category' => 'Fever & Pain',
            'dosage_form' => 'Tablet',
            'default_dosage' => '2 tablets',
            'default_frequency' => '3 times a day (after meal)',
            'default_duration' => '3 days',
            'indication' => 'For fever, mild headache, and body ache.',
            'stock_qty' => 240,
            'is_active' => true,
        ]);

        $medIbuprofen = Medicine::create([
            'medicine_code' => 'MED002',
            'medicine_name' => 'Ibuprofen 400mg',
            'category' => 'Fever & Pain',
            'dosage_form' => 'Tablet',
            'default_dosage' => '1 tablet',
            'default_frequency' => '3 times a day (after meal)',
            'default_duration' => '3 days',
            'indication' => 'For fever, pain, and mild swelling.',
            'stock_qty' => 90,
            'is_active' => true,
        ]);

        $medAntacid = Medicine::create([
            'medicine_code' => 'MED003',
            'medicine_name' => 'Antacid Chewable Tablet',
            'category' => 'Stomach Ache',
            'dosage_form' => 'Chewable Tablet',
            'default_dosage' => '2 tablets',
            'default_frequency' => '3 times a day (after meal)',
            'default_duration' => '5 days',
            'indication' => 'For stomach ache, gastric pain, and heartburn.',
            'stock_qty' => 120,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED004',
            'medicine_name' => 'Omeprazole 20mg',
            'category' => 'Stomach Ache',
            'dosage_form' => 'Capsule',
            'default_dosage' => '1 capsule',
            'default_frequency' => 'Once daily (before breakfast)',
            'default_duration' => '7 days',
            'indication' => 'For gastric acid and stomach burning.',
            'stock_qty' => 65,
            'is_active' => true,
        ]);

        $medOrs = Medicine::create([
            'medicine_code' => 'MED005',
            'medicine_name' => 'Oral Rehydration Salts (ORS)',
            'category' => 'Diarrhea',
            'dosage_form' => 'Sachet',
            'default_dosage' => '1 sachet in 250ml water',
            'default_frequency' => 'After each loose stool',
            'default_duration' => '3 days',
            'indication' => 'Replaces body water lost from diarrhea or vomiting.',
            'stock_qty' => 85,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED006',
            'medicine_name' => 'Loperamide 2mg',
            'category' => 'Diarrhea',
            'dosage_form' => 'Capsule',
            'default_dosage' => '1 capsule',
            'default_frequency' => 'After loose stool (max 4 a day)',
            'default_duration' => '2 days',
            'indication' => 'Helps stop sudden watery diarrhea.',
            'stock_qty' => 45,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED007',
            'medicine_name' => 'Activated Charcoal Tablet',
            'category' => 'Diarrhea',
            'dosage_form' => 'Tablet',
            'default_dosage' => '2 tablets',
            'default_frequency' => '3 times a day',
            'default_duration' => '2 days',
            'indication' => 'For mild stomach upset and food poisoning.',
            'stock_qty' => 55,
            'is_active' => true,
        ]);

        $medMefenamic = Medicine::create([
            'medicine_code' => 'MED008',
            'medicine_name' => 'Mefenamic Acid 250mg',
            'category' => 'Muscle Pain',
            'dosage_form' => 'Tablet',
            'default_dosage' => '1 tablet',
            'default_frequency' => '3 times a day (after meal)',
            'default_duration' => '3 days',
            'indication' => 'For muscle pain, cramps, and joint pain.',
            'stock_qty' => 70,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED009',
            'medicine_name' => 'Pain Relief Cream 30g',
            'category' => 'Cream & Skin',
            'dosage_form' => 'Cream',
            'default_dosage' => 'Apply thin layer',
            'default_frequency' => '2 to 3 times a day',
            'default_duration' => '5 days',
            'indication' => 'For sore muscles, sprains, and stiff neck.',
            'stock_qty' => 30,
            'is_active' => true,
        ]);

        $medLozenge = Medicine::create([
            'medicine_code' => 'MED010',
            'medicine_name' => 'Throat Lozenge',
            'category' => 'Sore Throat',
            'dosage_form' => 'Lozenge',
            'default_dosage' => '1 lozenge',
            'default_frequency' => 'Every 3 to 4 hours',
            'default_duration' => '3 days',
            'indication' => 'Soothes sore throat and dry throat pain.',
            'stock_qty' => 110,
            'is_active' => true,
        ]);

        $medCetirizine = Medicine::create([
            'medicine_code' => 'MED011',
            'medicine_name' => 'Cetirizine 10mg',
            'category' => 'Flu & Cold',
            'dosage_form' => 'Tablet',
            'default_dosage' => '1 tablet',
            'default_frequency' => 'Once daily (at night)',
            'default_duration' => '5 days',
            'indication' => 'For runny nose (flu), sneezing, and mild skin itch.',
            'stock_qty' => 95,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED012',
            'medicine_name' => 'Chlorpheniramine 4mg',
            'category' => 'Flu & Cold',
            'dosage_form' => 'Tablet',
            'default_dosage' => '1 tablet',
            'default_frequency' => '3 times a day',
            'default_duration' => '3 days',
            'indication' => 'For cold, blocked nose, and itchy eyes (may cause sleepy).',
            'stock_qty' => 60,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED013',
            'medicine_name' => 'Sumatriptan 50mg',
            'category' => 'Migraine',
            'dosage_form' => 'Tablet',
            'default_dosage' => '1 tablet',
            'default_frequency' => 'When migraine starts (max 2 a day)',
            'default_duration' => '2 days',
            'indication' => 'For strong migraine headache relief.',
            'stock_qty' => 8,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED014',
            'medicine_name' => 'Hydrocortisone Cream 1%',
            'category' => 'Cream & Skin',
            'dosage_form' => 'Cream',
            'default_dosage' => 'Apply thin layer',
            'default_frequency' => 'Twice daily',
            'default_duration' => '5 days',
            'indication' => 'For skin rash, insect bites, and mild itching.',
            'stock_qty' => 25,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED015',
            'medicine_name' => 'Cough Syrup 100ml',
            'category' => 'Cough',
            'dosage_form' => 'Syrup',
            'default_dosage' => '10ml',
            'default_frequency' => '3 times a day',
            'default_duration' => '5 days',
            'indication' => 'Helps calm dry cough and throat irritation.',
            'stock_qty' => 40,
            'is_active' => true,
        ]);

        Medicine::create([
            'medicine_code' => 'MED016',
            'medicine_name' => 'Saline Eye Drops 10ml',
            'category' => 'Eye Care',
            'dosage_form' => 'Eye Drops',
            'default_dosage' => '2 drops each eye',
            'default_frequency' => '3 times a day',
            'default_duration' => '5 days',
            'indication' => 'For dry or tired eyes from long laptop screen time.',
            'stock_qty' => 9,
            'is_active' => true,
        ]);

        // 4. Seed Announcements (7 Infographics for slider + 3 Clinic Memos)
        Announcement::create([
            'title' => 'Quit Smoking & Vape Campaign on Campus',
            'category_id' => $catQuit->id,
            'content_type' => 'infographic',
            'excerpt' => 'Get free advice and a simple quit plan from our Quit Smoking & Vape Officer.',
            'infographic_stat' => 'Free 1-to-1 support for all UiTM students',
            'read_time' => '3 min read',
            'related_service' => 'quit_smoking',
            'content' => "Stopping smoking or vaping is easier when you have a clear plan.\n\nOur clinic provides private advice sessions where you can set a target quit date, understand craving triggers, and learn simple habits to replace smoking or vaping.\n\nAll sessions are kept private and are open to students who want to start slow or quit completely.",
            'tips' => "Drink a glass of cold water when you feel a craving.\nRemove lighters or extra pods from your desk.\nTell one close friend so they can support you.",
            'image_key' => 'vape-smoking',
            'show_in_slider' => true,
            'is_urgent' => false,
            'published_date' => now()->subDays(2),
            'author_id' => $quitOfficer->id,
        ]);

        Announcement::create([
            'title' => 'Simple Ways to Handle Exam Stress',
            'category_id' => $catMental->id,
            'content_type' => 'infographic',
            'excerpt' => 'Feeling stressed with assignments or final exams? Talk to our counselor early.',
            'infographic_stat' => '15-minute daily breaks improve study focus',
            'read_time' => '3 min read',
            'related_service' => 'stress',
            'content' => "Many students feel tired, worried, or unable to sleep during assignment weeks.\n\nBreaking your study tasks into smaller parts and taking short walks outside can help your mind calm down.\n\nIf stress makes it hard to eat, sleep, or focus in class, book a private Stress Consultant session through this portal.",
            'tips' => "Split big assignments into small daily goals.\nSleep at least 6 to 8 hours before an exam.\nTalk to a friend, family member, or our campus counselor.",
            'image_key' => 'stress-management',
            'show_in_slider' => true,
            'is_urgent' => false,
            'published_date' => now()->subDays(4),
            'author_id' => $counselor->id,
        ]);

        Announcement::create([
            'title' => 'Drink Enough Water During Hot Weather',
            'category_id' => $catHealth->id,
            'content_type' => 'infographic',
            'excerpt' => 'Prevent headaches, fever, and tiredness by drinking water regularly every day.',
            'infographic_stat' => 'Aim for 6 to 8 glasses of plain water daily',
            'read_time' => '2 min read',
            'related_service' => 'doctor',
            'content' => "Hot campus weather can quickly cause dehydration, especially if you walk between lectures.\n\nCommon signs include dry lips, headache, feeling dizzy, and low energy. Always carry a water bottle in your bag and avoid skipping water for sweet drinks.\n\nIf you feel dizzy or develop a fever, rest in a cool room and submit a Doctor Consultation.",
            'tips' => "Carry a refillable water bottle to every class.\nDrink water before you start feeling thirsty.\nCut down on energy drinks and very sweet iced tea.",
            'image_key' => 'healthy-diet',
            'show_in_slider' => true,
            'is_urgent' => false,
            'published_date' => now()->subDays(5),
            'author_id' => $doctor->id,
        ]);

        Announcement::create([
            'title' => 'Better Sleep Habits for Busy Students',
            'category_id' => $catMental->id,
            'content_type' => 'infographic',
            'excerpt' => 'Late-night phone scrolling can affect your morning classes and mood.',
            'infographic_stat' => 'Avoid bright screens 30 mins before sleep',
            'read_time' => '3 min read',
            'related_service' => 'stress',
            'content' => "Good sleep helps your body recover and makes it easier to remember what you studied.\n\nTry to sleep and wake up around the same time every day, even on weekends. Avoid drinking coffee late at night.\n\nOur Stress Consultant can help if you often struggle to fall asleep.",
            'tips' => "Put your phone on silent 30 minutes before bed.\nAvoid caffeine after 5:00 PM.\nKeep your bedroom dark and cool.",
            'image_key' => 'sleep-hygiene',
            'show_in_slider' => true,
            'is_urgent' => false,
            'published_date' => now()->subDays(6),
            'author_id' => $counselor->id,
        ]);

        Announcement::create([
            'title' => 'Common Fever, Flu & Sore Throat Care',
            'category_id' => $catHealth->id,
            'content_type' => 'infographic',
            'excerpt' => 'Know when to rest at home and when to consult a clinic doctor online.',
            'infographic_stat' => 'Rest early to recover faster & protect friends',
            'read_time' => '3 min read',
            'related_service' => 'doctor',
            'content' => "Fever, runny nose, cough, and sore throat spread easily inside classrooms and hostels.\n\nIf you feel unwell, wear a mask when going out, drink warm water, and rest properly. Do not share drinks or utensils with roommates.\n\nRequest an online Doctor Consultation if symptoms last more than 2 days or if you need a medical assessment.",
            'tips' => "Wear a face mask if coughing or sneezing.\nWash hands often with soap and water.\nTake medicine only according to the doctor's instructions.",
            'image_key' => 'haze-alert',
            'show_in_slider' => true,
            'is_urgent' => false,
            'published_date' => now()->subDays(7),
            'author_id' => $doctor->id,
        ]);

        Announcement::create([
            'title' => 'Prevent Gastric & Stomach Ache During Lectures',
            'category_id' => $catNutrition->id,
            'content_type' => 'infographic',
            'excerpt' => 'Skipping breakfast and eating too late can trigger gastric pain.',
            'infographic_stat' => 'Eat small regular meals on time',
            'read_time' => '2 min read',
            'related_service' => 'doctor',
            'content' => "Many students get stomach pain or gastric because they skip meals before morning classes.\n\nKeep simple snacks like biscuits or bananas in your bag if you have back-to-back lectures. Try to cut down on very spicy food and strong coffee on an empty stomach.\n\nDoctors can prescribe antacids or gastric medicine if the pain keeps coming back.",
            'tips' => "Do not skip breakfast before 8:00 AM classes.\nLimit very spicy food and instant noodles at night.\nAvoid lying down immediately after a big meal.",
            'image_key' => 'diabetes-awareness',
            'show_in_slider' => true,
            'is_urgent' => false,
            'published_date' => now()->subDays(8),
            'author_id' => $doctor->id,
        ]);

        Announcement::create([
            'title' => 'Quick Stretching for Muscle & Neck Pain',
            'category_id' => $catHealth->id,
            'content_type' => 'infographic',
            'excerpt' => 'Long hours on a laptop can cause stiff shoulders, neck, and back pain.',
            'infographic_stat' => 'Stand up & stretch every 45 minutes',
            'read_time' => '2 min read',
            'related_service' => 'doctor',
            'content' => "Sitting hunched over a laptop for hours puts strain on your neck and lower back.\n\nTake a 2-minute break every 45 minutes to roll your shoulders, stretch your arms, and look away from the screen.\n\nIf muscle pain lasts several days, consult our doctor for proper advice and relief cream.",
            'tips' => "Keep your laptop screen at eye level when possible.\nStretch your neck and shoulders every hour.\nApply a warm towel or pain relief cream on sore muscles.",
            'image_key' => 'doctor-consult',
            'show_in_slider' => true,
            'is_urgent' => false,
            'published_date' => now()->subDays(9),
            'author_id' => $doctor->id,
        ]);

        // Clinic Memos (including official operating hours!)
        Announcement::create([
            'title' => 'Updated Medical Clinic & e-Doctor Business Hours',
            'category_id' => $catHours->id,
            'content_type' => 'memo',
            'excerpt' => 'Online e-Doctor consultations follow Pusat Kesihatan UiTM Medical Clinic operating hours.',
            'infographic_stat' => 'Open Mon-Fri (Closed Sat, Sun & Public Holiday)',
            'read_time' => '2 min read',
            'related_service' => 'doctor',
            'content' => "Please take note of the official operating hours for Medical Clinic and e-Doctor online consultation:\n\nTHROUGH OUT SEMESTER\n- Monday to Thursday: 8:00 AM - 9:00 PM (Last Registration: 8:45 PM)\n- Friday: 8:00 AM - 12:15 PM (Last Registration: 12:00 PM) and 2:45 PM - 9:00 PM (Last Registration: 8:45 PM)\n- Saturday, Sunday & Public Holiday: CLOSED\n\nDURING SEMESTER BREAK\n- Monday to Thursday: 8:00 AM - 1:00 PM (Last Registration: 12:45 PM) and 2:00 PM - 5:00 PM (Last Registration: 4:45 PM)\n- Friday: 8:00 AM - 12:15 PM (Last Registration: 12:00 PM) and 2:45 PM - 5:00 PM (Last Registration: 4:45 PM)\n- Saturday, Sunday & Public Holiday: CLOSED\n\nYou may still submit your request anytime, and our team will reply during operating hours.",
            'tips' => "Register at least 15 minutes before the closing time.\nBring your Student ID card when collecting medicine at the Pharmacy Counter.\nFor emergencies outside operating hours, please visit the nearest hospital emergency unit.",
            'image_key' => null,
            'show_in_slider' => false,
            'is_urgent' => true,
            'published_date' => now()->toDateString(),
            'effective_date' => now()->subDays(1)->toDateString(),
            'expiry_date' => now()->addMonths(6)->toDateString(),
            'author_id' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Medicine Pickup Reminder at Pharmacy Counter',
            'category_id' => $catClinicNotice->id,
            'content_type' => 'memo',
            'excerpt' => 'Bring your UiTM Student Card and Consultation Slip when collecting prescribed medicine.',
            'infographic_stat' => 'Ground Floor, Pharmacy Counter',
            'read_time' => '1 min read',
            'related_service' => 'doctor',
            'content' => "Once your online consultation status shows 'Ready for Pickup', please come to the Pharmacy Counter at Ground Floor, Pusat Kesihatan UiTM.\n\nPlease bring your Student ID card and show your digital or printed Consultation Slip so the staff can verify your reference number quickly.",
            'tips' => "Check your consultation status before heading to the clinic.\nFollow the medicine dosage and duration written on your slip.\nAsk the pharmacist if you have any allergies before taking new medicine.",
            'image_key' => null,
            'show_in_slider' => false,
            'is_urgent' => false,
            'published_date' => now()->subDays(3)->toDateString(),
            'effective_date' => now()->subDays(3)->toDateString(),
            'expiry_date' => now()->addMonths(3)->toDateString(),
            'author_id' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Dental Clinic & Ramadan Schedule Information',
            'category_id' => $catHours->id,
            'content_type' => 'memo',
            'excerpt' => 'Reference operating hours for Dental Clinic and Ramadan period.',
            'infographic_stat' => 'Walk-in registration closes earlier than clinic closing',
            'read_time' => '2 min read',
            'related_service' => 'none',
            'content' => "DENTAL CLINIC (Through Out Semester & Semester Break)\n- Monday to Thursday: 8:00 AM - 1:00 PM (Last Reg: 12:30 PM) & 2:00 PM - 5:00 PM (Last Reg: 4:00 PM)\n- Friday: 8:00 AM - 12:15 PM (Last Reg: 11:45 AM) & 2:45 PM - 5:00 PM (Last Reg: 4:00 PM)\n- Saturday, Sunday & Public Holiday: CLOSED\n\nDENTAL CLINIC (During Ramadan)\n- Monday to Thursday: 8:00 AM - 1:00 PM (Last Reg: 12:00 PM) & 1:30 PM - 4:30 PM (Last Reg: 3:30 PM)\n- Friday: 8:00 AM - 12:30 PM (Last Reg: 12:00 PM) & 2:30 PM - 4:30 PM (Last Reg: 3:30 PM)\n- Saturday, Sunday & Public Holiday: CLOSED",
            'tips' => "Check the Services page for the full Medical & Dental operating hours table.",
            'image_key' => null,
            'show_in_slider' => false,
            'is_urgent' => false,
            'published_date' => now()->subDays(5)->toDateString(),
            'effective_date' => now()->subDays(5)->toDateString(),
            'expiry_date' => now()->addMonths(6)->toDateString(),
            'author_id' => $admin->id,
        ]);

        // 5. Seed Consultations, Chat Messages, and Prescriptions
        $c1 = Consultation::create([
            'reference_no' => 'PKU-2026-1001',
            'student_id' => $student1->id,
            'doctor_id' => $doctor->id,
            'service_type' => 'doctor',
            'concern_code' => 'fever_flu',
            'concern_label' => 'Fever, Flu & Sore Throat',
            'duration_days' => 2,
            'prior_medication' => 'Drank warm water only',
            'symptoms_detail' => 'Having mild fever since yesterday evening, runny nose, and sore throat when swallowing.',
            'consult_mode' => 'chat',
            'status' => 'Completed',
            'doctor_notes' => 'Mild viral upper respiratory symptoms. Advised to rest, drink more water, and wear a mask around others.',
            'mc_eligible' => 'Yes',
            'mc_days' => 1,
            'pickup_status' => 'Ready for Pickup',
        ]);

        Prescription::create([
            'consultation_id' => $c1->id,
            'medicine_id' => $medParacetamol->id,
            'medicine_name' => $medParacetamol->medicine_name,
            'dosage' => '2 tablets',
            'frequency' => '3 times a day (after meal)',
            'duration' => '3 days',
            'quantity' => 1,
            'notes' => 'Take if fever or headache persists.',
        ]);

        Prescription::create([
            'consultation_id' => $c1->id,
            'medicine_id' => $medCetirizine->id,
            'medicine_name' => $medCetirizine->medicine_name,
            'dosage' => '1 tablet',
            'frequency' => 'Once daily (at night)',
            'duration' => '5 days',
            'quantity' => 1,
            'notes' => 'For runny nose and sneezing.',
        ]);

        Prescription::create([
            'consultation_id' => $c1->id,
            'medicine_id' => $medLozenge->id,
            'medicine_name' => $medLozenge->medicine_name,
            'dosage' => '1 lozenge',
            'frequency' => 'Every 3 to 4 hours',
            'duration' => '3 days',
            'quantity' => 1,
            'notes' => 'Do not chew, let it dissolve slowly.',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $c1->id,
            'sender_id' => null,
            'sender_role' => 'system',
            'message' => 'Consultation request submitted. Dr. Aina Sofea Binti Hassan will attend shortly.',
        ]);
        ConsultationMessage::create([
            'consultation_id' => $c1->id,
            'sender_id' => $student1->id,
            'sender_role' => 'student',
            'message' => 'Salam Doctor, my throat feels sore and I have a light fever since last night.',
        ]);
        ConsultationMessage::create([
            'consultation_id' => $c1->id,
            'sender_id' => $doctor->id,
            'sender_role' => 'doctor',
            'message' => 'Waalaikumussalam Daniel. Do you have any cough or difficulty breathing?',
        ]);
        ConsultationMessage::create([
            'consultation_id' => $c1->id,
            'sender_id' => $student1->id,
            'sender_role' => 'student',
            'message' => 'No breathing issue, just tired and slight runny nose.',
        ]);
        ConsultationMessage::create([
            'consultation_id' => $c1->id,
            'sender_id' => $doctor->id,
            'sender_role' => 'doctor',
            'message' => 'Alright, I have added your medicine list and approved 1 day rest slip. You can collect your medicine at the Pharmacy Counter.',
        ]);

        $c2 = Consultation::create([
            'reference_no' => 'PKU-2026-1002',
            'student_id' => $student2->id,
            'doctor_id' => $doctor->id,
            'service_type' => 'doctor',
            'concern_code' => 'stomach_diarrhea',
            'concern_label' => 'Stomach Ache & Diarrhea',
            'duration_days' => 1,
            'prior_medication' => 'None',
            'symptoms_detail' => 'Stomach cramp and went to toilet 3 times since morning after eating outside last night.',
            'consult_mode' => 'chat',
            'status' => 'In Progress',
            'doctor_notes' => 'Checking hydration level and meal history.',
            'mc_eligible' => 'Pending',
            'mc_days' => 0,
            'pickup_status' => 'Not Applicable',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $c2->id,
            'sender_id' => null,
            'sender_role' => 'system',
            'message' => 'Dr. Aina Sofea Binti Hassan has joined the waiting room.',
        ]);
        ConsultationMessage::create([
            'consultation_id' => $c2->id,
            'sender_id' => $doctor->id,
            'sender_role' => 'doctor',
            'message' => 'Hi Izzah, are you still able to drink plain water without vomiting?',
        ]);

        $c3 = Consultation::create([
            'reference_no' => 'PKU-2026-1003',
            'student_id' => $student4->id,
            'doctor_id' => $counselor->id,
            'service_type' => 'stress',
            'concern_code' => 'exam_stress',
            'concern_label' => 'Academic & Exam Stress',
            'duration_days' => 7,
            'severity_level' => 7,
            'prior_medication' => 'None',
            'symptoms_detail' => 'Finding it hard to focus on revision because of multiple group deadlines in the same week.',
            'consult_mode' => 'video',
            'meeting_link' => 'https://meet.google.com/uitm-health-room',
            'status' => 'Waiting',
            'mc_eligible' => 'Pending',
            'mc_days' => 0,
            'pickup_status' => 'Not Applicable',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $c3->id,
            'sender_id' => null,
            'sender_role' => 'system',
            'message' => 'Your Stress Consultant request is in the queue. Please wait during operating hours.',
        ]);

        $c4 = Consultation::create([
            'reference_no' => 'PKU-2026-1004',
            'student_id' => $student1->id,
            'doctor_id' => $quitOfficer->id,
            'service_type' => 'quit_smoking',
            'concern_code' => 'vape_quit',
            'concern_label' => 'Stop Vaping Plan',
            'duration_days' => 30,
            'severity_level' => 8,
            'habit_details' => 'Pod vape daily (about 1 pod every 4 days)',
            'target_quit_date' => now()->addDays(21)->toDateString(),
            'prior_medication' => 'Tried stopping for 3 days before',
            'symptoms_detail' => 'Want to stop vaping slowly before next semester and save money.',
            'consult_mode' => 'chat',
            'status' => 'Accepted',
            'mc_eligible' => 'No',
            'mc_days' => 0,
            'pickup_status' => 'Not Applicable',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $c4->id,
            'sender_id' => $quitOfficer->id,
            'sender_role' => 'quit_consultant',
            'message' => 'Hi Daniel, good step setting a target quit date. Let us list down when you usually reach for your vape.',
        ]);
    }
}
