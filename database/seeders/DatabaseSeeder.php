<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Temple;
use App\Models\Festival;
use App\Models\DarshanBooking;
use App\Models\Donation;
use App\Models\StaticPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@temple.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'mobile' => '9999999999',
            'address' => 'Temple Office, Main Block',
        ]);

        $devotee = User::create([
            'name' => 'Manoj Devotee',
            'email' => 'devotee@temple.com',
            'password' => Hash::make('devotee123'),
            'role' => 'devotee',
            'mobile' => '9876543210',
            'address' => '456 Spiritual St, Sacred Meadows',
        ]);

        // 2. Seed Temples with Custom Deity Themes
        $durga = Temple::create([
            'name' => 'Durga Devi Temple',
            'description' => 'A sacred temple dedicated to Goddess Durga, representing feminine power and cosmic victory over evil. Situated atop the picturesque Vindhya hills, it attracts thousands of pilgrims who seek courage, strength, and blessings.',
            'location' => 'Hilltop Town, Vindhyas',
            'opening_time' => '06:00:00',
            'closing_time' => '21:00:00',
            'theme_tint' => 'durga',
            'image_path' => 'temple_durga.jpg',
        ]);

        // Seed Temple Manager linked to Durga Devi Temple
        User::create([
            'name' => 'Durga Temple Manager',
            'email' => 'manager@temple.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
            'mobile' => '9888888888',
            'address' => 'Durga Temple Quarters',
            'temple_id' => $durga->id,
        ]);

        $shiva = Temple::create([
            'name' => 'Sri Someshwara Shiva Temple',
            'description' => 'A peaceful ancient temple of Lord Shiva located on the riverbank, offering a calm and serene atmosphere for meditation and inner peace. The temple houses a historical stone lingam and hosts divine evening aartis.',
            'location' => 'Riverbank Valley, Ganges',
            'opening_time' => '05:00:00',
            'closing_time' => '22:00:00',
            'theme_tint' => 'shiva',
            'image_path' => 'temple_shiva.jpg',
        ]);

        $vishnu = Temple::create([
            'name' => 'Anantha Padmanabha Vishnu Temple',
            'description' => 'A majestic temple dedicated to Lord Vishnu, the preserver of the universe. Adorned with beautiful traditional gold structures and carvings, this temple represents the cosmic energy of protection and prosperity.',
            'location' => 'Royal City, Kerala',
            'opening_time' => '07:00:00',
            'closing_time' => '20:00:00',
            'theme_tint' => 'vishnu',
            'image_path' => 'temple_vishnu.jpg',
        ]);

        $ganesha = Temple::create([
            'name' => 'Siddhivinayak Ganesha Temple',
            'description' => 'A highly popular temple dedicated to Lord Ganesha, the remover of obstacles. Known for bringing good fortune and prosperity to all new ventures, devotees visit here to pray before starting new life phases.',
            'location' => 'Downtown Center, Mumbai',
            'opening_time' => '06:00:00',
            'closing_time' => '20:30:00',
            'theme_tint' => 'ganesha',
            'image_path' => 'temple_ganesha.jpg',
        ]);

        // 3. Seed Festivals
        Festival::create([
            'name' => 'Maha Navratri Utsav',
            'description' => 'Nine nights of vibrant prayers, devotional music, and cultural dances celebrating the victory of Goddess Durga over the demon Mahishasura.',
            'date' => '2026-10-12',
            'temple_id' => $durga->id,
            'image_path' => 'festival_navratri.jpg',
        ]);

        Festival::create([
            'name' => 'Maha Shivratri Jagran',
            'description' => 'An all-night prayer vigil, spiritual chanting, and continuous ritual bathing (Abhishekam) of the sacred Lingam to celebrate the Tandava dance of Lord Shiva.',
            'date' => '2027-03-06',
            'temple_id' => $shiva->id,
            'image_path' => 'festival_shivratri.jpg',
        ]);

        Festival::create([
            'name' => 'Sri Krishna Janmashtami',
            'description' => 'Celebrating the birth of Lord Krishna with butter pots (Dahi Handi), devotional bhajans, and beautiful midnight celebrations.',
            'date' => '2026-09-03',
            'temple_id' => $vishnu->id,
            'image_path' => 'festival_janmashtami.jpg',
        ]);

        Festival::create([
            'name' => 'Ganesh Chaturthi Mahotsav',
            'description' => 'The grand ten-day festival welcoming Lord Ganesha to homes and public pandals, filled with modak offerings, songs, and colorful processions.',
            'date' => '2026-09-15',
            'temple_id' => $ganesha->id,
            'image_path' => 'festival_ganesha.jpg',
        ]);

        // 4. Seed Static Pages
        StaticPage::create([
            'key' => 'about_us',
            'title' => 'About Us - Sacred Temple Administration',
            'content' => 'Welcome to the Sacred Temple Administration portal. Our mission is to preserve the rich spiritual heritage of our ancient temples and provide hassle-free facilities for devotees. We handle temple maintenance, daily rituals, darshan slot bookings, and secure digital donation collection. Through transparent management, we ensure that every contribution goes directly to temple welfare, social activities, and preservation of sacred art.',
        ]);

        StaticPage::create([
            'key' => 'contact_us',
            'title' => 'Contact Us - Get in Touch',
            'content' => 'For support, inquiries, or special pooja bookings, feel free to contact us:\n\nEmail: info@templeadministration.org\nPhone: +91 99999 88888\nAddress: Sacred Temple Administration Head Office, Central Circle, New Delhi - 110001\nOffice Hours: 9:00 AM to 6:00 PM (Monday to Saturday)',
        ]);

        StaticPage::create([
            'key' => 'privacy_policy',
            'title' => 'Privacy Policy',
            'content' => 'We value your privacy. The Temple Administration portal collects only the necessary personal data (such as name, email, mobile number, and donation amount) to issue booking numbers and donation receipts. Payment transactions are processed securely through payment gateways, and we do not store credit card or banking credentials. Your data is never shared with third-party marketers.',
        ]);

        StaticPage::create([
            'key' => 'terms_of_service',
            'title' => 'Terms of Service',
            'content' => 'By registering on the Temple Administration portal, you agree to provide accurate information for darshan booking and donations. Darshan tickets are non-transferable and subject to security guidelines at the temple. Donations once made are voluntary and non-refundable, contributing to the religious and charitable activities of the temple administration.',
        ]);

        // 5. Seed Bookings
        DarshanBooking::create([
            'booking_number' => 'BK-20260609-001',
            'devotee_id' => $devotee->id,
            'temple_id' => $durga->id,
            'booking_date' => '2026-06-15',
            'time_slot' => 'Morning',
            'number_of_devotees' => 3,
            'status' => 'accepted',
            'remarks' => 'Confirmed. Please carry your ID proof.',
        ]);

        DarshanBooking::create([
            'booking_number' => 'BK-20260609-002',
            'devotee_id' => $devotee->id,
            'temple_id' => $shiva->id,
            'booking_date' => '2026-06-20',
            'time_slot' => 'Evening',
            'number_of_devotees' => 2,
            'status' => 'pending',
            'remarks' => null,
        ]);

        // 6. Seed Donations
        Donation::create([
            'donation_number' => 'DN-20260609-001',
            'devotee_id' => $devotee->id,
            'temple_id' => $durga->id,
            'amount' => 5001.00,
            'payment_method' => 'UPI',
            'transaction_id' => 'TXN9876543210',
            'remarks' => 'For temple decoration',
        ]);

        Donation::create([
            'donation_number' => 'DN-20260609-002',
            'devotee_id' => $devotee->id,
            'temple_id' => $vishnu->id,
            'amount' => 10008.00,
            'payment_method' => 'Card',
            'transaction_id' => 'TXN1122334455',
            'remarks' => 'Special annadanam (food distribution)',
        ]);
    }
}
