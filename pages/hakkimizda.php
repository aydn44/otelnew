<?php
// Hakkımızda sayfası içeriği
$page_title = "Hakkımızda";
$page_description = "Hotel Marina City hakkında bilgi alın. Otelimizin tarihi, misyonu ve vizyonu hakkında detaylı bilgiler.";

// Sayfa içeriği
$content = <<<HTML
<div class="bg-blue-600 text-white py-16">
    <div class="container mx-auto text-center">
        <h1 class="text-4xl font-bold mb-4">Hakkımızda</h1>
        <p class="text-xl">Hotel Marina City'nin büyüleyici atmosferini keşfedin</p>
    </div>
</div>

<div class="container mx-auto py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold mb-6 text-center">Hotel Marina City</h2>
        
        <div class="mb-10">
            <h3 class="text-2xl font-semibold mb-4">Tarihçemiz</h3>
            <p class="mb-4">Hotel Marina City, 2010 yılında İstanbul'un tarihi merkezinde kurulmuş, lüks ve konforu bir araya getiren bir oteldir. Kurulduğu günden bu yana misafirlerine en kaliteli hizmeti sunmayı amaçlayan otelimiz, şehrin kalbinde yer alan konumuyla hem iş hem de tatil amaçlı seyahat edenler için ideal bir seçenektir.</p>
            <p class="mb-4">Yıllar içinde sürekli kendini yenileyen ve geliştiren Hotel Marina City, modern tasarımı ve üstün hizmet anlayışıyla sektörde öncü bir konuma gelmiştir. Otelimiz, misafirlerine unutulmaz bir konaklama deneyimi sunmak için her detayı özenle planlamaktadır.</p>
        </div>
        
        <div class="mb-10">
            <h3 class="text-2xl font-semibold mb-4">Misyonumuz</h3>
            <p class="mb-4">Misafirlerimize ev konforunda, güvenli ve huzurlu bir ortam sunarak, beklentilerinin ötesinde bir konaklama deneyimi yaşatmak. Her misafirimizin özel olduğu bilinciyle, kişiselleştirilmiş hizmet anlayışımızla fark yaratmak ve sürdürülebilir turizm anlayışıyla çevreye saygılı bir işletme olmak.</p>
        </div>
        
        <div class="mb-10">
            <h3 class="text-2xl font-semibold mb-4">Vizyonumuz</h3>
            <p class="mb-4">İstanbul'un en çok tercih edilen ve en yüksek misafir memnuniyetine sahip otellerinden biri olmak. Sürekli yenilenen ve gelişen hizmet anlayışımızla, turizm sektöründe örnek gösterilen bir marka haline gelmek ve uluslararası standartlarda hizmet kalitesini sürdürmek.</p>
        </div>
        
        <div class="mb-10">
            <h3 class="text-2xl font-semibold mb-4">Değerlerimiz</h3>
            <ul class="list-disc pl-6 space-y-2">
                <li>Misafir memnuniyeti odaklı hizmet anlayışı</li>
                <li>Profesyonellik ve güvenilirlik</li>
                <li>Yenilikçilik ve sürekli gelişim</li>
                <li>Çevreye ve topluma karşı sorumluluk</li>
                <li>Takım çalışması ve işbirliği</li>
                <li>Etik değerlere bağlılık</li>
            </ul>
        </div>
        
        <div class="mb-10">
            <h3 class="text-2xl font-semibold mb-4">Tesisimiz</h3>
            <p class="mb-4">Hotel Marina City, modern mimarisi ve şık tasarımıyla dikkat çeken bir tesistir. Otelimizde farklı ihtiyaçlara yönelik tasarlanmış oda seçenekleri, dünya mutfaklarından lezzetler sunan restoranlar, toplantı ve etkinlikler için özel salonlar bulunmaktadır.</p>
            <p class="mb-4">Ayrıca, misafirlerimizin dinlenebileceği ve rahatlayabileceği spa ve fitness merkezi, açık yüzme havuzu gibi imkanlar da sunmaktayız. Her detayı düşünülmüş tesisimizde, konforunuz için gereken her şey düşünülmüştür.</p>
        </div>
    </div>
</div>
HTML;

// Sayfa içeriğini göster
echo $content;
?>