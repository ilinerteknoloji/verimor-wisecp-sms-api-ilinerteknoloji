Verimor WISECP SMS Module

Verimor SMS API entegrasyonu ile WISECP sisteminiz üzerinden SMS gönderimi yapmanızı sağlar.

This module allows you to send SMS via Verimor API directly from your WISECP system.

## TÜRKÇE DOKÜMANTASYON

## KURULUM

WISECP dosyalarınızın bulunduğu sunucuya giriş yapın.

Aşağıdaki dizine gidin:

/coremio/modules/SMS/

Verimor klasörünü bu dizine yükleyin.

WISECP paneline giriş yapın.

Ayarlar → SMS Ayarları → Tüm Modüller → Verimor yolunu takip edin.

Verimor API bilgileriniz ile gerekli alanları doldurun.

## YAPILANDIRMA

Kullanıcı Adı: Verimor API kullanıcı adınız

Şifre: Verimor API şifreniz

Gönderici Başlığı (Origin): Onaylı SMS başlığınız

Datacoding: Genellikle 0 veya 1

Timeout: API bağlantı süresi (önerilen: 30)

## ÖNEMLİ NOTLAR

Verimor paneli üzerinden sunucu IP adresinize API erişim izni vermeyi unutmayın.

Gönderici başlığı Verimor tarafında onaylı olmalıdır.

API kullanıcı adı ve şifrenizin doğru olduğundan emin olun.

İlk testte basit bir mesaj ile gönderim yapmanız önerilir.

## ÖZELLİKLER

Verimor SMS API entegrasyonu

WISECP ile tam uyumlu yapı

SMS gönderimi

Bakiye sorgulama

Stabil ve hızlı çalışma

## ENGLISH DOCUMENTATION

## INSTALLATION

Access your server where WISECP is installed.

Navigate to the following directory:

/coremio/modules/SMS/

Upload the Verimor folder into this directory.

Login to your WISECP admin panel.

Navigate to Settings → SMS Settings → All Modules → Verimor

Enter your Verimor API credentials.

## CONFIGURATION

Username: Your Verimor API username

Password: Your Verimor API password

Sender ID (Origin): Approved sender name

Datacoding: Usually 0 or 1

Timeout: API connection timeout (recommended: 30)

## IMPORTANT NOTES

Make sure to allow your server IP address for API access in your Verimor panel.

Your sender ID must be approved in Verimor.

Ensure your API credentials are correct.

It is recommended to test with a simple SMS first.

## FEATURES

Verimor SMS API integration

Fully compatible with WISECP

SMS sending

Balance check

Fast and stable system

## FOLDER STRUCTURE

Verimor/

Verimor.php

config.php

Source/

controllers/

pages/

lang/

logo.png

index.html

## DEVELOPER

Developed by IlinerTeknoloji

https://ilinerteknoloji.com

## LICENSE

Bu proje ücretsiz olarak dağıtılmaktadır.

Kullanabilir ve geliştirebilirsiniz ancak lütfen orijinal geliştirici bilgisini kaldırmayınız.

This project is distributed for free.

You are free to use and modify it, but please keep the original credits.
