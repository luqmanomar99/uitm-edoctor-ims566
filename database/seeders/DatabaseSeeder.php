<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds all 5 demo accounts (password: password123), 7 student-friendly
 * health announcements, 4 sample consultations, 9 chat messages, and
 * 3 prescription items from Pusat Kesihatan UiTM e-Doctor v2.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pre-hash once so seeding stays fast (all demo accounts use password123)
        $demoPassword = Hash::make('password123');
        $users = [];

        $users[1] = User::updateOrCreate(
            ['uitm_id' => "2024889123"],
            [
                'full_name' => "Luqman Bin Omar",
                'email' => "luqman@student.uitm.edu.my",
                'password' => $demoPassword,
                'phone' => "012-3456789",
                'faculty' => "Faculty of Information Science",
                'role' => "student",
                'specialty_title' => null,
            ]
        );
        $users[2] = User::updateOrCreate(
            ['uitm_id' => "2024112233"],
            [
                'full_name' => "Nur Aisyah Binti Rahman",
                'email' => "aisyah@student.uitm.edu.my",
                'password' => $demoPassword,
                'phone' => "019-8765432",
                'faculty' => "Faculty of Business & Management",
                'role' => "student",
                'specialty_title' => null,
            ]
        );
        $users[3] = User::updateOrCreate(
            ['uitm_id' => "DR1001"],
            [
                'full_name' => "Dr. Aina Sofea",
                'email' => "aina.sofea@uitm.edu.my",
                'password' => $demoPassword,
                'phone' => "03-55443630",
                'faculty' => "Pusat Kesihatan UiTM",
                'role' => "doctor",
                'specialty_title' => "Medical Officer (General Health)",
            ]
        );
        $users[4] = User::updateOrCreate(
            ['uitm_id' => "CS2001"],
            [
                'full_name' => "En. Amirul Hakim",
                'email' => "amirul.hakim@uitm.edu.my",
                'password' => $demoPassword,
                'phone' => "03-55443631",
                'faculty' => "Pusat Kesihatan UiTM",
                'role' => "counselor",
                'specialty_title' => "Registered Stress & Wellness Counselor",
            ]
        );
        $users[5] = User::updateOrCreate(
            ['uitm_id' => "QS3001"],
            [
                'full_name' => "Pn. Farah Nadia",
                'email' => "farah.nadia@uitm.edu.my",
                'password' => $demoPassword,
                'phone' => "03-55443833",
                'faculty' => "Pusat Kesihatan UiTM",
                'role' => "quit_consultant",
                'specialty_title' => "Quit Smoking & Vape Consultant (mQuit)",
            ]
        );

        // 7 Health Announcements (auto-featured in homepage slider)
        Announcement::updateOrCreate(
            ['image_key' => "vape-smoking"],
            [
                'title' => "Vape & Smoking Among Students: Small Steps Towards a Smoke-Free Campus",
                'category' => "Quit Smoking & Vape",
                'excerpt' => "Curious about cutting down on pod vaping or cigarettes without judgment? Here is how nicotine affects student energy, sleep, and monthly budget — plus free support at Pusat Kesihatan UiTM.",
                'infographic_stat' => "Save ~RM300/month by quitting",
                'read_time' => "5 min read",
                'related_service' => "quit_smoking",
                'content' => "Many university students start smoking or using flavoured vape pods out of curiosity, social circles, or as a quick way to unwind after late-night assignments. Over time, nicotine quietly builds a cycle where you feel restless or tired simply between classes. What makes quitting feel difficult is rarely a lack of willpower — it is simply how nicotine trains the brain to expect quick dopamine hits during stressful routines.\n\nOne common myth on campus is that vaping is completely harmless because it smells sweet and leaves less smoke on clothes. While aerosol differs from cigarette smoke, most flavoured pods still carry high nicotine salt levels that can quietly increase heart rate, dry out your throat, disturb deep sleep, and reduce stamina when climbing hostel stairs or playing evening sports.\n\nThink about the student budget too. Spending RM15 to RM20 every few days on pods, coils, or cigarette packs easily adds up to RM250–RM350 every single month. That is money that could cover groceries, transport home, or saving up for a new laptop upgrade by the end of the semester.\n\nYou do not have to stop everything overnight or feel embarrassed about asking for help. Cutting back gradually starts with noticing your personal triggers — whether it happens right after meals, while gaming with friends, or during stressful exam weeks. Swapping that routine for cold plain water, sugar-free mints, or a short brisk walk often helps a craving pass within five minutes.\n\nAt Pusat Kesihatan UiTM, our Quit Smoking & Vape Consultant runs confidential, supportive online check-ins designed specifically for students. Together, you can pick a realistic target quit date, discuss practical craving strategies, and find out whether Nicotine Replacement Therapy (NRT) support from Klinik Berhenti Merokok (mQuit) suits you. Every small step counts toward fresher breathing, better sleep, and a healthier semester.",
                'tips' => "Delay your first vape or cigarette by 30 minutes each morning|Track how much money you spend on pods or packs for one week|Drink a glass of cool water whenever a craving hits during study breaks|Tell one close roommate or friend so they can support your goal|Avoid hanging out in smoking areas right after meals for the first two weeks|Book a free, confidential Quit Smoking & Vape e-Consultation anytime",
                'show_in_slider' => true,
                'published_date' => "2026-12-18",
                'author_id' => $users[5]->id,
            ]
        );
        Announcement::updateOrCreate(
            ['image_key' => "diabetes-awareness"],
            [
                'title' => "Early Diabetes Awareness for Students: Watch Your Sweet Drinks Habit",
                'category' => "Healthy Lifestyle",
                'excerpt' => "Iced teh tarik, 3-in-1 coffee, and late-night boba drinks feel harmless during study weeks. Learn simple sugar-smart swaps and free student screening options before habits catch up.",
                'infographic_stat' => "Limit added sugar < 50g/day",
                'read_time' => "5 min read",
                'related_service' => "doctor",
                'content' => "When people hear the word diabetes, they often assume it only affects older adults. However, health clinics across Malaysia are seeing rising numbers of young adults with early blood sugar changes — largely driven by daily sweetened drinks, irregular meal times, and sitting at desks for long hours during university years.\n\nThink about a typical student day: an iced milo or teh tarik with breakfast, a canned coffee before an afternoon lecture, and a sweet drink during dinner or supper at the mamak. Without realizing it, those drinks alone can push sugar intake far beyond the Ministry of Health recommendation of roughly 50 grams (about 10 teaspoons) per day — even before counting biscuits, sauces, or desserts.\n\nEarly signs are usually subtle and easy to brush off as normal assignment fatigue. Feeling unusually sleepy right after meals, waking up thirsty often, visiting the washroom more frequently, or experiencing slow recovery from mild tiredness are gentle reminders to pause and check in with your lifestyle habits.\n\nGood news: small, realistic swaps make a huge difference without forcing you to give up food you enjoy. Ordering teh O kosong, kopi O kurang manis, or keeping a chilled reusable bottle of plain water beside your laptop cuts hundreds of empty calories every week. Adding a 20-minute evening walk around the campus track or hostel field helps your muscles use blood sugar efficiently.\n\nIf you have a family history of diabetes or simply want peace of mind, Pusat Kesihatan UiTM encourages students to check their blood glucose and body weight during routine clinic visits. You can also start by consulting a Medical Doctor online if you have noticed persistent fatigue, thirst, or questions about your daily habits.",
                'tips' => "Order drinks kurang manis or kosong at least five days a week|Keep a 1-litre plain water bottle visible on your study desk|Swap sugary 3-in-1 sachets for plain tea or black coffee with less sugar|Pair sweet snacks with protein or fruit instead of eating them on an empty stomach|Aim for 20 to 30 minutes of walking between evening classes or after dinner|Ask our e-Doctor about free glucose screening if diabetes runs in your family",
                'show_in_slider' => true,
                'published_date' => "2026-12-15",
                'author_id' => $users[3]->id,
            ]
        );
        Announcement::updateOrCreate(
            ['image_key' => "stress-management"],
            [
                'title' => "Managing Academic Stress, Assignments & Exam Burnout Healthily",
                'category' => "Mental Wellness",
                'excerpt' => "Feeling overwhelmed before deadlines or finals does not mean you are failing. Try practical pacing routines and learn how our separate Stress Consultant service supports UiTM students confidentially.",
                'infographic_stat' => "40 min study + 10 min break",
                'read_time' => "5 min read",
                'related_service' => "stress",
                'content' => "Back-to-back lab reports, group presentations, and final revision weeks can easily turn normal study focus into exhaustion. Many students push through with zero breaks, skip meals, and scroll endlessly late at night — only to notice their memory dropping, patience thinning, and motivation fading right when exams arrive.\n\nStress becomes easier to manage once you separate urgent tasks from everything else. Instead of staring at a giant list of chapters, write down just three realistic goals for today. Working in focused 40-minute blocks followed by a true 10-minute screen-free break helps your brain absorb information much faster than marathon four-hour sessions.\n\nPhysical care directly resets your mood. Five slow breaths — inhaling gently for four seconds, holding briefly, and exhaling for six seconds — signals your nervous system to slow down before a presentation or tough paper. Stepping outside for morning daylight and eating proper meals keep stress hormones steadier throughout the day.\n\nDo not underestimate the value of talking things out early. You do not need to wait until stress feels unmanageable before reaching out to someone neutral. Sharing worries with a trusted friend, family member, or counselor often brings clarity you cannot find alone inside your room.\n\nPusat Kesihatan UiTM provides a dedicated Stress & Mental Wellness Consultation separate from general medical visits. Every chat or video session with our Registered Counselor is strictly confidential, non-judgmental, and focused on practical coping tools tailored to university life. Book a session anytime you feel overloaded.",
                'tips' => "Break large assignments into three small checkboxes per day|Use the 40-minute focus and 10-minute stretch cycle instead of non-stop cramming|Try 4-6 slow deep breathing whenever your chest feels tight before exams|Put your phone out of arm reach during study blocks to reduce mental clutter|Talk early with a roommate or trusted mentor rather than keeping stress bottled up|Book a confidential Stress Consultant session via our portal whenever needed",
                'show_in_slider' => true,
                'published_date' => "2026-12-12",
                'author_id' => $users[4]->id,
            ]
        );
        Announcement::updateOrCreate(
            ['image_key' => "healthy-diet"],
            [
                'title' => "Budget-Friendly Balanced Meals: Suku-Suku Separuh Guide for Hostel Life",
                'category' => "Nutrition",
                'excerpt' => "Eating healthier on a student allowance is possible right at campus cafes. Follow the Ministry of Health Suku-Suku Separuh plate formula without complicated meal prep.",
                'infographic_stat' => "1/4 Carb · 1/4 Protein · 1/2 Veg",
                'read_time' => "4 min read",
                'related_service' => "doctor",
                'content' => "Between tight lecture schedules and student budgets, surviving on instant noodles or deep-fried cafe snacks can feel like the easiest option. While quick meals are fine once in a while, eating mostly refined carbs leaves you hungry again within two hours and makes afternoon lectures feel noticeably heavier.\n\nThe Malaysian Ministry of Health Suku-Suku Separuh visual plate guide works anywhere — even at mixed rice (nasi campur) stalls inside campus. Picture splitting your plate into three simple sections: one quarter carbohydrates (rice, noodles, or bread), one quarter protein (grilled chicken, fish, eggs, tofu, or tempeh), and half the plate vegetables and fruits.\n\nYou can apply this cleanly on a RM7 to RM9 budget. Choose steamed rice with one ladle of soup or light sauce, pick grilled or braised chicken/fish instead of heavily battered dishes, and scoop two colourful vegetables such as kangkung, cabbage, or cucumber. Keep boiled eggs, bananas, or wholemeal bread in your hostel room for easy morning breakfasts.\n\nSkipping breakfast to rush to 8 AM classes is one of the fastest routes to midday headaches and sugary snack cravings. Even a quick slice of wholemeal bread with peanut butter and a glass of water wakes up your focus smoothly until lunchtime.\n\nBalanced eating is not about strict dieting or punishing yourself after a celebration meal with friends. It is about making most of your weekly plates slightly more nourishing so your body stays steady through lectures, labs, and weekend activities.",
                'tips' => "Fill half your plate with vegetables or fresh local fruit like guava and banana|Choose boiled, grilled, or soup-based proteins over fried items on weekdays|Carry nuts, wholemeal crackers, or fruit instead of buying vending machine snacks|Eat a light breakfast within two hours of waking to prevent afternoon crashes|Drink plain water with meals instead of ordering sweet iced beverages every time|Limit instant noodles to occasional backup meals and add an egg plus leafy greens",
                'show_in_slider' => true,
                'published_date' => "2026-12-09",
                'author_id' => $users[3]->id,
            ]
        );
        Announcement::updateOrCreate(
            ['image_key' => "sleep-hygiene"],
            [
                'title' => "Fixing Your Sleep Routine During Busy Assignment & Final Exam Weeks",
                'category' => "Student Wellness",
                'excerpt' => "Pulling all-nighters actually lowers exam recall. Discover practical bedroom and caffeine habits that help hostel students wake up refreshed without sleeping in late.",
                'infographic_stat' => "Aim for 7–8 hours nightly",
                'read_time' => "4 min read",
                'related_service' => "stress",
                'content' => "Late-night scrolling, group project calls past midnight, and energy drinks at 2 AM have become almost a rite of passage on campus. Yet research consistently shows that pulling all-nighters cuts short-term memory consolidation, slows reaction speed, and leaves you making careless mistakes in exam halls.\n\nYour brain sorts and saves everything you studied during deep sleep cycles. Aiming for 7 to 8 steady hours each night — even during exam week — almost always beats reading tired notes until sunrise. Going to bed and waking up at roughly the same time every day strengthens your internal body clock so falling asleep becomes effortless.\n\nWatch your caffeine cut-off time. Coffee, strong tea, and energy drinks stay active in your body for six to eight hours. A cup at 5 PM can keep your mind buzzing well past midnight even if your eyes feel exhausted. Try switching to plain water, warm milk, or caffeine-free drinks after 2 PM.\n\nCreating a simple 20-minute wind-down cue also helps when living in a shared hostel room. Dimming harsh desk lamps, plugging your phone in across the room, and reading a light non-study book or listening to calm audio signals your brain that work is finished for the day.\n\nIf trouble falling asleep lasts for weeks or stems from constant racing thoughts, do not hesitate to speak with our Stress Consultant or a Medical Doctor online for personalized guidance.",
                'tips' => "Cut off coffee, teh tarik, and energy drinks after 2:00 PM|Place your phone face down away from your pillow 30 minutes before sleep|Keep afternoon power naps short at 20 to 30 minutes before 4:00 PM|Open curtains right after waking to get natural morning sunlight|Keep a simple bedside notebook to jot down tomorrow tasks so your mind relaxes|Aim for a consistent sleep and wake window even on weekends",
                'show_in_slider' => true,
                'published_date' => "2026-12-06",
                'author_id' => $users[4]->id,
            ]
        );
        Announcement::updateOrCreate(
            ['image_key' => "haze-alert"],
            [
                'title' => "Staying Safe & Comfortable on Campus During Hazy Weather",
                'category' => "Health Advisory",
                'excerpt' => "When Shah Alam skies turn slightly hazy, simple precautions keep students breathing comfortably while moving between colleges, libraries, and lecture halls.",
                'infographic_stat' => "8+ glasses of water daily",
                'read_time' => "4 min read",
                'related_service' => "doctor",
                'content' => "During warm, dry months, mild to moderate haze can drift across campus corridors and outdoor sports fields. While healthy students usually experience little beyond dry throats or slight eye irritation, spending hours outdoors without simple protection can make headaches and mild coughs linger longer than needed.\n\nMake checking the daily Air Pollutant Index (APIMS) part of your morning routine whenever the sky looks unusually misty. On days when air quality dips toward unhealthy levels, shift jogging or futsal sessions indoors to the gym or covered halls, and avoid sitting near open dusty walkways during afternoon peak heat.\n\nHydration is your easiest everyday defense. Carrying a refillable bottle and sipping plain water frequently keeps your throat moist and helps clear irritants comfortably. Wearing a well-fitting disposable or reusable face mask when walking between bus stops and faculty blocks makes a noticeable difference if you commute on foot or motorcycle.\n\nInside hostel rooms and rented houses, keep windows closed during peak afternoon haze and wipe down dusty desks with a damp cloth rather than a dry duster. If you have asthma or allergies, always keep your prescribed inhaler inside your daily bag.\n\nShould mild throat irritation, dry cough, or watery eyes last more than three days, start a virtual Doctor Consultation through Pusat Kesihatan UiTM e-Doctor. For any sudden shortness of breath or chest tightness, proceed immediately to the nearest clinic or Emergency Department.",
                'tips' => "Check APIMS readings before planning outdoor sports or evening runs|Wear a neat face mask when walking or riding across campus on hazy days|Sip 8 or more glasses of plain water throughout the day to soothe dry throats|Keep hostel windows closed during peak afternoon haze hours|Students with asthma should always keep reliever inhalers accessible|Book an online Doctor Consultation if mild cough or sore throat lasts over 3 days",
                'show_in_slider' => true,
                'published_date' => "2026-12-03",
                'author_id' => $users[3]->id,
            ]
        );
        Announcement::updateOrCreate(
            ['image_key' => "doctor-consult"],
            [
                'title' => "Guide to Pusat Kesihatan UiTM e-Doctor Hours & Clinic Medicine Pickup",
                'category' => "Clinic Notice",
                'excerpt' => "Learn how to choose between our three separated online services — Doctor, Stress Consultant, and Quit Smoking & Vape — plus weekday hours and Counter 2 pharmacy pickup.",
                'infographic_stat' => "Mon–Fri · 8:00 AM – 5:00 PM",
                'read_time' => "4 min read",
                'related_service' => "none",
                'content' => "Pusat Kesihatan UiTM e-Doctor connects registered students with healthcare professionals from your hostel room or faculty lounge — helping reduce queue congestion for mild everyday health concerns, wellness guidance, and quit-smoking support.\n\nTo make your visit faster and more relevant, our portal now separates consultations into three dedicated services. Choose Doctor Consultation for mild physical health concerns like colds, gastritis, fever, or minor rashes. Choose Stress & Mental Wellness Consultation to speak confidentially with a counselor about exam anxiety, burnout, or sleep stress. Choose Quit Smoking & Vape Consultation to receive practical, supportive guidance from our mQuit specialist.\n\nAll virtual consultations operate Monday to Friday, from 8:00 AM to 5:00 PM (excluding public holidays). Once you submit a short intake form, you will enter the Virtual Waiting Room where you can message your assigned consultant directly or join a video call link when shared.\n\nAfter a Doctor Consultation is completed, you can view and print your official e-Prescription Slip right from your My Records page. Bring your digital or printed slip along with your UiTM Student Card to Counter 2 (Pharmacy) at Pusat Kesihatan UiTM within 48 hours to collect prescribed medication.\n\nPlease note that e-Doctor is strictly for non-emergency support. If you experience chest pain, difficulty breathing, severe bleeding, high persistent fever over 3 days, or sudden severe distress, please visit Pusat Kesihatan UiTM physically or proceed immediately to the nearest hospital Emergency Department.",
                'tips' => "Pick the right service: Doctor, Stress Consultant, or Quit Smoking & Vape|Complete the short concern form accurately before entering the Waiting Room|Use Chat or Video Call mode during weekday hours (8:00 AM – 5:00 PM)|Bring your UiTM Student Card when collecting medication at Counter 2|Save or print your official slip directly from the My Records page|Visit the clinic in person immediately for emergencies or worsening symptoms",
                'show_in_slider' => true,
                'published_date' => "2026-12-01",
                'author_id' => $users[3]->id,
            ]
        );

        // 4 Sample Consultations across all 3 separated services
        $consultations = [];
        $consultations[1] = Consultation::updateOrCreate(
            ['reference_no' => "CONS-2026-0001"],
            [
                'student_id' => $users[1]->id,
                'doctor_id' => $users[3]->id,
                'service_type' => "doctor",
                'concern_code' => "URTI",
                'concern_label' => "URTI (Cold / Sore Throat / Cough)",
                'duration_days' => 2,
                'severity_level' => null,
                'habit_details' => null,
                'target_quit_date' => null,
                'prior_medication' => "Paracetamol 500mg (1 tablet yesterday night)",
                'symptoms_detail' => "Mild sore throat and runny nose since yesterday evening after walking in the rain.",
                'consult_mode' => "chat",
                'meeting_link' => null,
                'status' => "Completed",
                'doctor_notes' => "Consistent with mild viral URTI. Advised warm salt-water gargles, adequate hydration, and sufficient rest. Return physically if fever exceeds 38.5C or symptoms persist beyond 3 days.",
                'mc_eligible' => "Yes",
                'mc_days' => 1,
                'pickup_status' => "Ready for Pickup",
            ]
        );
        $consultations[2] = Consultation::updateOrCreate(
            ['reference_no' => "CONS-2026-0002"],
            [
                'student_id' => $users[2]->id,
                'doctor_id' => null,
                'service_type' => "doctor",
                'concern_code' => "GASTRO",
                'concern_label' => "Gastritis / Stomach Discomfort",
                'duration_days' => 1,
                'severity_level' => null,
                'habit_details' => null,
                'target_quit_date' => null,
                'prior_medication' => "None",
                'symptoms_detail' => "Upper stomach discomfort and bloating since skipping lunch before afternoon lab.",
                'consult_mode' => "video",
                'meeting_link' => null,
                'status' => "Waiting",
                'doctor_notes' => null,
                'mc_eligible' => "Pending",
                'mc_days' => 0,
                'pickup_status' => "Not Applicable",
            ]
        );
        $consultations[3] = Consultation::updateOrCreate(
            ['reference_no' => "CONS-2026-0003"],
            [
                'student_id' => $users[1]->id,
                'doctor_id' => null,
                'service_type' => "stress",
                'concern_code' => "STRESS_EXAM",
                'concern_label' => "Academic Stress & Exam Burnout",
                'duration_days' => 5,
                'severity_level' => 7,
                'habit_details' => null,
                'target_quit_date' => null,
                'prior_medication' => "None",
                'symptoms_detail' => "Feeling mentally drained with three assignment deadlines and poor sleep over the past week. Hoping to discuss pacing strategies.",
                'consult_mode' => "chat",
                'meeting_link' => null,
                'status' => "Waiting",
                'doctor_notes' => null,
                'mc_eligible' => "Pending",
                'mc_days' => 0,
                'pickup_status' => "Not Applicable",
            ]
        );
        $consultations[4] = Consultation::updateOrCreate(
            ['reference_no' => "CONS-2026-0004"],
            [
                'student_id' => $users[2]->id,
                'doctor_id' => $users[5]->id,
                'service_type' => "quit_smoking",
                'concern_code' => "QUIT_VAPE",
                'concern_label' => "Quit Vaping / Pod Support",
                'duration_days' => 30,
                'severity_level' => 8,
                'habit_details' => "Vape Pod · 1 pod every 2 days",
                'target_quit_date' => "2027-01-15",
                'prior_medication' => "None",
                'symptoms_detail' => "Trying to cut down before final exams because vaping dries my throat and affects morning jogging stamina.",
                'consult_mode' => "chat",
                'meeting_link' => null,
                'status' => "Accepted",
                'doctor_notes' => "Great readiness level. We will start by identifying after-meal triggers and setting a gradual step-down plan before target quit date.",
                'mc_eligible' => "No",
                'mc_days' => 0,
                'pickup_status' => "Not Applicable",
            ]
        );

        // Waiting Room & Live Chat Messages (seeded once per consultation)
        if ($consultations[1]->messages()->count() === 0) {
            ConsultationMessage::create([
                'consultation_id' => $consultations[1]->id,
                'sender_id' => null,
                'sender_role' => "system",
                'message' => "You are in the Virtual Waiting Room. Please wait while a Medical Doctor joins the session.",
            ]);
            ConsultationMessage::create([
                'consultation_id' => $consultations[1]->id,
                'sender_id' => $users[3]->id,
                'sender_role' => "doctor",
                'message' => "Hello Luqman, I am Dr. Aina Sofea. I see you have had a mild sore throat for 2 days. Do you have any fever or difficulty breathing?",
            ]);
            ConsultationMessage::create([
                'consultation_id' => $consultations[1]->id,
                'sender_id' => $users[1]->id,
                'sender_role' => "student",
                'message' => "Hi Dr., no difficulty breathing. Just slight warm forehead last night and mild cough.",
            ]);
            ConsultationMessage::create([
                'consultation_id' => $consultations[1]->id,
                'sender_id' => $users[3]->id,
                'sender_role' => "doctor",
                'message' => "Alright, I have issued your e-Prescription and 1-day MC. Please collect your medicine at Counter 2, Pusat Kesihatan UiTM with your Student Card.",
            ]);
        }
        if ($consultations[2]->messages()->count() === 0) {
            ConsultationMessage::create([
                'consultation_id' => $consultations[2]->id,
                'sender_id' => null,
                'sender_role' => "system",
                'message' => "You are in the Virtual Waiting Room. Please wait while a Medical Doctor reviews your concern.",
            ]);
        }
        if ($consultations[3]->messages()->count() === 0) {
            ConsultationMessage::create([
                'consultation_id' => $consultations[3]->id,
                'sender_id' => null,
                'sender_role' => "system",
                'message' => "Welcome to the confidential Wellness Waiting Room. A Registered Stress Consultant will be with you shortly.",
            ]);
        }
        if ($consultations[4]->messages()->count() === 0) {
            ConsultationMessage::create([
                'consultation_id' => $consultations[4]->id,
                'sender_id' => null,
                'sender_role' => "system",
                'message' => "Welcome to the mQuit Support Waiting Room. Your Quit Smoking & Vape Consultant will join shortly.",
            ]);
            ConsultationMessage::create([
                'consultation_id' => $consultations[4]->id,
                'sender_id' => $users[5]->id,
                'sender_role' => "quit_consultant",
                'message' => "Hi Aisyah, I am Pn. Farah Nadia. Proud of you for taking this step! What time of day do you usually feel the strongest urge to vape?",
            ]);
            ConsultationMessage::create([
                'consultation_id' => $consultations[4]->id,
                'sender_id' => $users[2]->id,
                'sender_role' => "student",
                'message' => "Usually right after dinner and while staying up doing assignments around 11 PM.",
            ]);
        }

        // Prescription / Action Plan Items (seeded once per consultation)
        if ($consultations[1]->prescriptions()->count() === 0) {
            Prescription::create([
                'consultation_id' => $consultations[1]->id,
                'medicine_name' => "Paracetamol 500mg Tablet",
                'dosage' => "2 tablets (1000mg)",
                'frequency' => "Every 6 hours when needed (fever/pain)",
                'duration' => "3 days",
            ]);
            Prescription::create([
                'consultation_id' => $consultations[1]->id,
                'medicine_name' => "Cetirizine 10mg Tablet",
                'dosage' => "1 tablet",
                'frequency' => "Once daily at night",
                'duration' => "5 days",
            ]);
            Prescription::create([
                'consultation_id' => $consultations[1]->id,
                'medicine_name' => "Strepsils Throat Lozenges",
                'dosage' => "1 lozenge",
                'frequency' => "Dissolve slowly every 3–4 hours",
                'duration' => "3 days",
            ]);
        }
    }
}
