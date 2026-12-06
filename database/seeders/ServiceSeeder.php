<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'HRI-CV', 'hri-cv', 'Individual', 'Individu',
                'Layanan pemeriksaan dan verifikasi informasi kandidat untuk membantu perusahaan memastikan kesesuaian data sebelum proses rekrutmen.',
                'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=85',
                'https://hri-check.com/',
            ],
            [
                'HRI-JOB', 'hri-job', 'Company & Individual', 'Perusahaan & Individu',
                'Platform yang membantu perusahaan mencari dan menemukan kandidat sesuai dengan kebutuhan posisi yang tersedia.',
                'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85',
                'https://hri-check.com/job',
            ],
            [
                'HRI-COMPANY', 'hri-company', 'Company', 'Perusahaan',
                'Layanan yang menyediakan informasi dan dukungan terkait kebutuhan perusahaan untuk membantu proses pencarian serta pengelolaan informasi bisnis.',
                'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85',
                'https://hri-check.com/company',
            ],
            [
                'Identity Verification', 'identity-verification', 'Individual', 'Individu & Perusahaan',
                'Layanan untuk memverifikasi identitas seseorang berdasarkan data yang tersedia guna memastikan informasi yang diberikan sesuai dan dapat dipercaya.',
                'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=85',
                null,
            ],
            [
                'Education Verification', 'education-verification', 'Individual', 'Individu & Perusahaan',
                'Layanan untuk melakukan verifikasi riwayat pendidikan kandidat, seperti institusi pendidikan dan informasi akademik yang tercantum dalam data kandidat.',
                'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=85',
                null,
            ],
            [
                'Employment Verification', 'employment-verification', 'Individual', 'Individu & Perusahaan',
                'Layanan untuk memverifikasi riwayat pekerjaan kandidat, termasuk pengalaman kerja dan informasi perusahaan tempat kandidat pernah bekerja.',
                'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=85',
                null,
            ],
            [
                'Certification Verification', 'certification-verification', 'Individual', 'Individu & Perusahaan',
                'Layanan untuk memeriksa keabsahan sertifikasi atau kualifikasi yang dimiliki kandidat sesuai dengan informasi yang diberikan.',
                'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=85',
                null,
            ],
            [
                'Recruitment Risk Reduction', 'recruitment-risk-reduction', 'Company', 'Perusahaan',
                'Layanan yang membantu perusahaan mengurangi risiko dalam proses rekrutmen melalui pemeriksaan dan verifikasi informasi kandidat.',
                'https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1200&q=85',
                null,
            ],
            [
                'Company Search', 'company-search', 'Company', 'Perusahaan',
                'Layanan untuk membantu pencarian dan pengumpulan informasi mengenai perusahaan sebagai bagian dari kebutuhan verifikasi dan pemeriksaan data.',
                'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=85',
                null,
            ],
            [
                'AI Support for Work', 'ai-support-for-work', 'Company', 'Perusahaan',
                'Dukungan berbasis kecerdasan buatan yang membantu meningkatkan efisiensi pekerjaan melalui pengolahan informasi dan penyelesaian tugas tertentu.',
                'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=1200&q=85',
                null,
            ],
        ];

        foreach ($services as [$name, $slug, $category, $target, $description, $image, $externalUrl]) {
            Service::create([
                'name' => $name,
                'slug' => $slug,
                'category' => $category,
                'target' => $target,
                'description' => $description,
                'price' => null,
                'status' => 'Available',
                'image' => $image,
                'external_url' => $externalUrl,
            ]);
        }
    }
}
