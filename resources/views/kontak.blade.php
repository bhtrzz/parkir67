@extends('layouts.app')

@section('content')
<section class="fade-up max-w-7xl mx-auto px-6 py-16">
    
  <div class="text-center mb-14">
    <h1 class="text-4xl font-extrabold mb-4">
      Kontak <span class="text-luxuryPink">Kami</span>
    </h1>
    <p class="text-gray-600">
      Punya pertanyaan soal parkeren 67? Hubungi kami kapan saja 
    </p>
  </div>

  <div class="grid md:grid-cols-2 gap-12 items-start">

    <!-- Info Kontak -->
    <div class="bg-white rounded-3xl p-8 shadow hover:shadow-glow transition">
      <h3 class="text-2xl font-bold mb-6">📞 Informasi Kontak</h3>
      <ul class="space-y-4 text-gray-700">
        <li>📧 Email: <span class="font-semibold">info@607parkir.com</span></li>
        <li>📱 WhatsApp: <span class="font-semibold">085100060007</span></li>
        <li>📍 Alamat:RT.5/RW.1, Senayan, Kec. Kby. Baru, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12190</li>
        <li>🕒 Layanan: 10.00 – 04.00</li>
      </ul>
    </div>
</section>
@endsection
