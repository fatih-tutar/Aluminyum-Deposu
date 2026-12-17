<?php 

	require_once __DIR__.'/../config/init.php';

	if (!isLoggedIn()) {
		
		header("Location:/login");

		exit();

	}elseif(isLoggedIn()){

		$profil_id = guvenlik($_GET['id']);

		if ($profil_id != $user->id && $user->type != 2) {
			
			header("Location:/");

			exit();

		}else{

			$profil = $db->query("SELECT * FROM users WHERE id = '{$profil_id}'")->fetch(PDO::FETCH_ASSOC);
			$profil_yetkiler = guvenlik($profil['permissions']);
			$profil_adi = guvenlik($profil['name']);
			$profil_mail = guvenlik($profil['email']);
			$profil_tel = guvenlik($profil['phone']);
			$profil_phone_2 = guvenlik($profil['phone_2']);
			$profil_foto = guvenlik($profil['photo']);
			$unvan = guvenlik($profil['title']);
			$address = guvenlik($profil['address']);
			$nufus_cuzdani = guvenlik($profil['identity_card']);
			$is_basvuru_formu = guvenlik($profil['application_form']);
			$ikametgah_belgesi = guvenlik($profil['residence_certificate']);
			$saglik_raporu = guvenlik($profil['health_report']);
			$hireDate = guvenlik($profil['hire_date']);
			$profil_yetkileri_arrayi = array_pad(explode(",", $profil_yetkiler), 17, '0');

		}

		if (isset($_POST['bilgilerimiguncelle'])) {
			$name = guvenlik($_POST['name']);
			$title = guvenlik($_POST['title']);
			$email = guvenlik($_POST['email']);
			$phone = guvenlik($_POST['phone']);
			$phone_2 = guvenlik($_POST['phone_2']);
			$address = guvenlik($_POST['address']);
			$hireDate = guvenlik($_POST['hire_date']);

            // Mevcut dosya adlarını sakla (eski dosyaları silebilmek için)
            $oldPhoto      = $profil_foto;
            $oldIdentity   = $nufus_cuzdani;
            $oldAppForm    = $is_basvuru_formu;
            $oldResidence  = $ikametgah_belgesi;
            $oldHealth     = $saglik_raporu;

			if (!empty($_FILES['uploadfile']['name'])) {
				$temp = explode(".", $_FILES['uploadfile']['name']);
				$dosyaadi = $temp[0];
				$extension = end($temp);
				$randomsayi = rand(0,10000);;
				$upload_file = $dosyaadi.$randomsayi.".".$extension;
                $targetPhoto = "files/profile/".$upload_file;
                if (move_uploaded_file($_FILES['uploadfile']['tmp_name'], $targetPhoto)) {
                    if (!empty($oldPhoto)) {
                        $candidates = [
                            "files/profile/".$oldPhoto,
                            "files/img/pp/".$oldPhoto,
                        ];
                        foreach ($candidates as $path) {
                            if (file_exists($path)) {
                                @unlink($path);
                                break;
                            }
                        }
                    }
                }
			}else{
				$upload_file = $profil_foto;
			}
			if (!empty($_FILES['nufuscuzdani']['name'])) {
				$temp = explode(".", $_FILES['nufuscuzdani']['name']);
				$dosyaadi = $temp[0];
				$extension = end($temp);
				$randomsayi = rand(0,10000);;
				$nufuscuzdani = $dosyaadi.$randomsayi.".".$extension;
                $target = "files/documents/".$nufuscuzdani;
                if (move_uploaded_file($_FILES['nufuscuzdani']['tmp_name'], $target)) {
                    if (!empty($oldIdentity)) {
                        $candidates = [
                            "files/documents/".$oldIdentity,
                            "files/img/belgeler/".$oldIdentity,
                        ];
                        foreach ($candidates as $path) {
                            if (file_exists($path)) {
                                @unlink($path);
                                break;
                            }
                        }
                    }
                }
			}else{
				$nufuscuzdani = $nufus_cuzdani;
			}
			if (!empty($_FILES['isbasvuruformu']['name'])) {
				$temp = explode(".", $_FILES['isbasvuruformu']['name']);
				$dosyaadi = $temp[0];
				$extension = end($temp);
				$randomsayi = rand(0,10000);;
				$isbasvuruformu = $dosyaadi.$randomsayi.".".$extension;
                $target = "files/documents/".$isbasvuruformu;
                if (move_uploaded_file($_FILES['isbasvuruformu']['tmp_name'], $target)) {
                    if (!empty($oldAppForm)) {
                        $candidates = [
                            "files/documents/".$oldAppForm,
                            "files/img/belgeler/".$oldAppForm,
                        ];
                        foreach ($candidates as $path) {
                            if (file_exists($path)) {
                                @unlink($path);
                                break;
                            }
                        }
                    }
                }
			}else{
				$isbasvuruformu = $is_basvuru_formu;
			}
			if (!empty($_FILES['ikametgahbelgesi']['name'])) {
				$temp = explode(".", $_FILES['ikametgahbelgesi']['name']);
				$dosyaadi = $temp[0];
				$extension = end($temp);
				$randomsayi = rand(0,10000);;
				$ikametgahbelgesi = $dosyaadi.$randomsayi.".".$extension;
                $target = "files/documents/".$ikametgahbelgesi;
                if (move_uploaded_file($_FILES['ikametgahbelgesi']['tmp_name'], $target)) {
                    if (!empty($oldResidence)) {
                        $candidates = [
                            "files/documents/".$oldResidence,
                            "files/img/belgeler/".$oldResidence,
                        ];
                        foreach ($candidates as $path) {
                            if (file_exists($path)) {
                                @unlink($path);
                                break;
                            }
                        }
                    }
                }
			}else{
				$ikametgahbelgesi = $ikametgah_belgesi;
			}
			if (!empty($_FILES['saglikraporu']['name'])) {
				$temp = explode(".", $_FILES['saglikraporu']['name']);
				$dosyaadi = $temp[0];
				$extension = end($temp);
				$randomsayi = rand(0,10000);;
				$saglikraporu = $dosyaadi.$randomsayi.".".$extension;
                $target = "files/documents/".$saglikraporu;
                if (move_uploaded_file($_FILES['saglikraporu']['tmp_name'], $target)) {
                    if (!empty($oldHealth)) {
                        $candidates = [
                            "files/documents/".$oldHealth,
                            "files/img/belgeler/".$oldHealth,
                        ];
                        foreach ($candidates as $path) {
                            if (file_exists($path)) {
                                @unlink($path);
                                break;
                            }
                        }
                    }
                }
			}else{
				$saglikraporu = $saglik_raporu;
			}
			if (empty($name) === true) {
				$error = '<br/><div class="alert alert-danger" role="alert">Kullanıcı adınızı boş bıraktınız.</div>';
			}elseif (empty($email) === true) {
				$error = '<br/><div class="alert alert-danger" role="alert">E-posta kısmını boş bıraktınız.</div>';
			}elseif (empty($phone) === true) {
				$error = '<br/><div class="alert alert-danger" role="alert">Telefon kısmını boş bıraktınız.</div>';
			}else{
				$query = $db->prepare("UPDATE users SET name = ?, email = ?, title = ?, phone = ?, phone_2 = ?, hire_date = ?, address = ?, photo = ?, identity_card = ?, application_form = ?, residence_certificate = ?, health_report = ? WHERE id = ?");
				$guncelle = $query->execute(array($name, $email, $title, $phone, $phone_2, $hireDate, $address, $upload_file, $nufuscuzdani, $isbasvuruformu, $ikametgahbelgesi, $saglikraporu, $profil_id));
				header("Location:/profil/".$profil_id."?guncellendi");
				exit();
			}
		}

		if (isset($_POST['sifreyidegistir'])) {
			
			$eski_sifre = guvenlik($_POST['eski_sifre']);

			$yeni_sifre = guvenlik($_POST['yeni_sifre']);

			$sifre_tekrar = guvenlik($_POST['sifre_tekrar']);

			$md5lisifre = md5($yeni_sifre);

			if (empty($eski_sifre) === true || empty($yeni_sifre) === true || empty($sifre_tekrar) === true) {
				
				$error = '<br/><div class="alert alert-danger" role="alert" style="text-align:center;">Formda boş bırakılan alanlar var lütfen kontrol ediniz.</div>';

			}elseif ($user->password != md5($eski_sifre)) {
				
				$error = '<br/><div class="alert alert-danger" role="alert" style="text-align:center;">Mevcut şifrenizi yanlış girdiniz. Lütfen tekrar deneyiniz.</div>';

			}elseif ($yeni_sifre != $sifre_tekrar) {
				
				$error = '<br/><div class="alert alert-danger" role="alert" style="text-align:center;">Yeni şifreniz ve tekrarı birbiriyle örtüşmüyor. Lütfen tekrar deneyiniz.</div>';

			}else{

				$query = $db->prepare("UPDATE users SET password = ? WHERE id = ?");

				$guncelle = $query->execute(array($md5lisifre,$user->id));

				header("Location:/profil/".$user->id."?guncellendi");

				exit();

			}			

		}

		if (isset($_GET['guncellendi'])) {
			
			$error = '<br/><div class="alert alert-success" role="alert" style="text-align:center;">Bilgileriniz başarıyla güncellendi.</div>';

		}
		
		if (isset($_POST['yetkileriguncelle'])) {

			$kullanici_yetkileri = '0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0';

			$kullanici_yetkileri_arrayi = explode(",", $kullanici_yetkileri);

			if(isset($_POST['yetkialis'])){ $kullanici_yetkileri_arrayi[0] = 1; }

			if(isset($_POST['yetkifabrika'])){ $kullanici_yetkileri_arrayi[1] = 1; }

			if(isset($_POST['yetkiteklif'])){ $kullanici_yetkileri_arrayi[2] = 1; }

			if(isset($_POST['yetkisiparis'])){ $kullanici_yetkileri_arrayi[3] = 1; }

			if(isset($_POST['yetkiduzenleme'])){ $kullanici_yetkileri_arrayi[4] = 1; }

			if(isset($_POST['yetkiislemlerigorme'])){ $kullanici_yetkileri_arrayi[5] = 1; }

			if(isset($_POST['gelengidenigorme'])){ $kullanici_yetkileri_arrayi[6] = 1; }

			if(isset($_POST['yetkisatis'])){ $kullanici_yetkileri_arrayi[7] = 1; }

			if(isset($_POST['toplamgorme'])){ $kullanici_yetkileri_arrayi[8] = 1; }

			if(isset($_POST['ziyaretyetki'])){ $kullanici_yetkileri_arrayi[9] = 1; }

			if(isset($_POST['sevkiyatyetki'])){ $kullanici_yetkileri_arrayi[10] = 1; }

			if(isset($_POST['yetkiadet'])){ $kullanici_yetkileri_arrayi[11] = 1; }

			if(isset($_POST['yetkipalet'])){ $kullanici_yetkileri_arrayi[12] = 1; }

			if(isset($_POST['yetkialkop'])){ $kullanici_yetkileri_arrayi[13] = 1; }

			if(isset($_POST['ofisyetki'])){ $kullanici_yetkileri_arrayi[14] = 1; }

            if(isset($_POST['aracyetki'])){ $kullanici_yetkileri_arrayi[15] = 1; }

            if(isset($_POST['sayimraporu'])){ $kullanici_yetkileri_arrayi[16] = 1; }

			$kullanici_yetkileri = implode(",", $kullanici_yetkileri_arrayi);

			$query = $db->prepare("UPDATE users SET permissions = ? WHERE id = ?");

			$guncelle = $query->execute(array($kullanici_yetkileri,$profil_id));

			header("Location:/profil/".$profil_id);

			exit();

		}

        if (isset($_POST['kullanicisil'])) {

            // Mevcut kullanıcının dosyalarını al
            $stmt = $db->prepare("SELECT photo, identity_card, application_form, residence_certificate, health_report FROM users WHERE id = ?");
            $stmt->execute([$profil_id]);
            $userFiles = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($userFiles) {
                $fileFields = [
                    'photo'               => 'files/profile/',
                    'identity_card'       => 'files/documents/',
                    'application_form'    => 'files/documents/',
                    'residence_certificate'=> 'files/documents/',
                    'health_report'       => 'files/documents/',
                ];

                foreach ($fileFields as $field => $baseDir) {
                    $val = $userFiles[$field] ?? '';
                    if (empty($val)) continue;
                    $candidates = [
                        $baseDir.$val,
                        'files/img/belgeler/'.$val,
                        'files/img/pp/'.$val,
                    ];
                    foreach ($candidates as $path) {
                        if (file_exists($path)) {
                            @unlink($path);
                            break;
                        }
                    }
                }
            }

            $query = $db->prepare("UPDATE users SET is_deleted = ? WHERE id = ?");
            $update = $query->execute(array('1',$profil_id));

            header("Location:/yonetim");
            exit();

        }

        if (isset($_POST['pasiflestir'])) {

            $query = $db->prepare("UPDATE users SET is_passive = ? WHERE id = ?");

            $update = $query->execute(array('1',$profil_id));

            header("Location:/yonetim");

            exit();

        }

	}

?>

<!DOCTYPE html>

<html>

  <head>

    <title>Alüminyum Deposu</title>

    <?php include ROOT_PATH.'/template/head.php'; ?>

	<style>
		.pp {
			width: 115px;
			margin-top:15px;
		}
	</style>

  </head>

  <body>

    <?php include ROOT_PATH.'/template/banner.php' ?>

    <?= $error; ?>

    <div class="container">

		<div class="div4" style="padding:10px;">
			<div class="row">
                <div class="col-md-2 col-12" style="display:flex; justify-content:center; align-items:center;">
                    <img src="/files/<?= empty($profil_foto) ? 'profile/pp.png' : 'profile/'.$profil_foto ?>" alt="<?= $profil_adi ?> Profil Fotoğrafı" class="pp">
				</div>
				<div class="col-md-5 col-7 pt-3 pe-0">
					<h4><b><?= $profil_adi ?></b></h4>
					<h6><?= $unvan ?></h6>
					<h6><i class="fas fa-envelope me-2"></i><?= $profil_mail ?></h6>
					<h6><i class="fas fa-mobile-alt me-2" ></i><?= $profil_tel ?></h6>
					<h6><i class="fas fa-phone me-2"></i><?= $profil_phone_2 ?></h6>
					<p class="mb-1"><i class="fas fa-map-marker me-2"></i><?= $address ?></p>
				</div>
				<div class="col-md-5 col-5 pt-3 ps-0" style="display:flex; justify-content:end; align-items:end;">
					<div style="text-align:right;">
						<h6>
							<i class="fas fa-calendar-alt me-2"></i>
							<?= (new DateTime($hireDate))->format('d.m.Y') ?></h6>
						<h6>
							<i class="fas fa-id-card me-2"></i>
                                <?php if(empty($nufus_cuzdani)){ ?>
								Nüfus Cüzdanı Fotokopisi
                                <?php }else{ ?>
                                <a href="files/documents/<?= $nufus_cuzdani ?>" target="_blank">
									Nüfus Cüzdanı Fotokopisi
								</a>
							<?php } ?>
						</h6>
						<h6>
							<i class="fas fa-file-alt me-2"></i>
							<?php if(empty($is_basvuru_formu)){ ?>
								İş Başvuru Formu
                                <?php }else{ ?>
                                <a href="files/documents/<?= $is_basvuru_formu ?>" target="_blank">
									İş Başvuru Formu
								</a>
							<?php } ?>
						</h6>
						<h6>
							<i class="fas fa-map-marker-alt me-2"></i>
							<?php if(empty($ikametgah_belgesi)){ ?>
								İkâmetgâh Belgesi
                                <?php }else{ ?>
                                <a href="files/documents/<?= $ikametgah_belgesi ?>" target="_blank">
									İkâmetgâh Belgesi
								</a>
							<?php } ?>
						</h6>
						<h6>
							<i class="fas fa-file-medical me-2"></i>
							<?php if(empty($saglik_raporu)){ ?>
								Sağlık Raporu
                                <?php }else{ ?>
                                <a href="files/documents/<?= $saglik_raporu ?>" target="_blank">
									Sağlık Raporu
								</a>
							<?php } ?>
						</h6>
					</div>
				</div>
			</div>
			<hr/>
			<div style="display:flex; justify-content:end;">
				<button class="btn btn-success btn-sm me-2" onclick="return false" onmousedown="javascript:ackapa3('duzenlemedivi','sifredivi','yetkidivi');">Düzenle</button>
				<button class="btn btn-secondary btn-sm me-2" onclick="return false" onmousedown="javascript:ackapa3('sifredivi','duzenlemedivi','yetkidivi');">Şifre Değiştir</button>
				<?php if($user->type == 2) { ?>
					<button class="btn btn-warning btn-sm" onclick="return false" onmousedown="javascript:ackapa3('yetkidivi','sifredivi','duzenlemedivi');">Yetkiler</button>
				<?php } ?> 
			</div>
		</div>
    	
    	<div class="row">
    		
    		<div class="col-md-6 col-12">
    			
    			<div class="div4" id="duzenlemedivi" style="display:none;">
    	
			    	<form action="" method="POST" class="ms-1" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<b>Fotoğraf</b>
								<input type="file" name="uploadfile" style="margin-bottom: 10px;"><br/>
								<b>Ad Soyad</b>
								<input type="text" class="form-control form-control-sm mb-1" placeholder="Kullanıcı Adı" name="name" value="<?= $profil_adi ?>">
								<b>Ünvan</b>
								<input type="text" class="form-control form-control-sm mb-1" placeholder="Ünvan" name="title" value="<?= $unvan ?>">
								<b>E-posta Adresi</b>
								<input type="text" class="form-control form-control-sm mb-1" placeholder="E-posta Adresi" name="email" value="<?= $profil_mail ?>">
								<b>Telefon Numarası</b>
								<input type="text" class="form-control form-control-sm mb-1" placeholder="Telefon Numarası" name="phone" value="<?= $profil_tel ?>">
								<b>İkinci Telefon Numarası</b>
								<input type="text" class="form-control form-control-sm mb-1" placeholder="İkinci Telefon Numarası" name="phone_2" value="<?= $profil_phone_2 ?>">
								<b>Adres</b>
								<textarea name="address" id="adres" rows="3" class="form-control form-control-sm mb-1" placeholder="Adresinizi giriniz."><?= $address ?></textarea>
							</div>
							<div class="col-md-6">
								<?php if($user->type == 2){?>
									<b>İşe Giriş Tarihi</b>
									<input type="date" class="form-control form-control-sm mb-1" name="hire_date" value="<?= $hireDate ?>">	
								<?php } ?>
								<h6 class="mt-2"><b>Belgeler</b></h6>
                                <a href="<?= empty($nufus_cuzdani) ? '#' : 'files/documents/'.$nufus_cuzdani ?>" target="_blank" class="btn btn-<?= empty($nufus_cuzdani) ? 'secondary' : 'primary' ?> btn-sm mb-1">Nüfus Cüzdanı Fotokopisi</a>
								<input type="file" name="nufuscuzdani" style="margin-bottom: 10px;"><br/>
                                <a href="<?= empty($is_basvuru_formu) ? '#' : 'files/documents/'.$is_basvuru_formu ?>" target="_blank" class="btn btn-<?= empty($is_basvuru_formu) ? 'secondary' : 'primary' ?> btn-sm mb-1">İş Başvuru Formu</a>
								<input type="file" name="isbasvuruformu" style="margin-bottom: 10px;"><br/>
                                <a href="<?= empty($ikametgah_belgesi) ? '#' : 'files/documents/'.$ikametgah_belgesi ?>" target="_blank" class="btn btn-<?= empty($ikametgah_belgesi) ? 'secondary' : 'primary' ?> btn-sm mb-1">İkametgah Belgesi</a>
								<input type="file" name="ikametgahbelgesi" style="margin-bottom: 10px;"><br/>
                                <a href="<?= empty($saglik_raporu) ? '#' : 'files/documents/'.$saglik_raporu ?>" target="_blank" class="btn btn-<?= empty($saglik_raporu) ? 'secondary' : 'primary' ?> btn-sm mb-1">Sağlık Raporu</a>
								<input type="file" name="saglikraporu" style="margin-bottom: 10px;"><br/>
							</div>
						</div>
						<button type="submit" class="btn btn-success w-100" name="bilgilerimiguncelle">Bilgileri Güncelle</button>
			    	</form>

			    </div>

    		</div>

    		<div class="col-md-6 col-12">

    			<div class="div4" id="sifredivi" style="display:none; padding:10px;">
    			
    				<h5 style="margin-top: 10px;"><b>Şifre Değiştir</b></h5>

			    	<form action="" method="POST">

			    		<input type="password" class="form-control" style="margin-bottom: 10px;" name="eski_sifre" placeholder="Mevcut şifreyi giriniz.">

			    		<input type="password" class="form-control" style="margin-bottom: 10px;" name="yeni_sifre" placeholder="Yeni şifreyi giriniz.">

			    		<input type="password" class="form-control" style="margin-bottom: 10px;" name="sifre_tekrar" placeholder="Yeni şifreyi tekrar ediniz.">

			    		<button type="submit" class="btn btn-primary w-100" name="sifreyidegistir">Şifreyi Güncelle</button>

			    	</form>

			    </div>

    		</div>

    	</div>
		<?php if($user->type == 2){ ?>
			<div class="div4 px-3" id="yetkidivi" style="display:none;">
				<h5 style="margin-top: 10px;"><b>Yetkiler</b></h5>
				<form action="" method="POST">
					<div class="row">
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="adetCheckbox" name="yetkiadet" <?= $profil_yetkileri_arrayi[11] == '1' ? 'checked' : '' ?>>
								<label for="adetCheckbox">Adet</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="paletCheckbox" name="yetkipalet" <?= $profil_yetkileri_arrayi[12] == '1' ? 'checked' : '' ?>>
								<label for="paletCheckbox">Palet</label>
							</div>
						</div>
						<div class="col-md-2 col-4 px-0">
							<div class="form-group">
								<input type="checkbox" id="alkopCheckbox" name="yetkialkop" <?= $profil_yetkileri_arrayi[13] == '1' ? 'checked' : '' ?>>
								<label for="alkopCheckbox">Alkop</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="alisCheckbox" name="yetkialis" <?= $profil_yetkileri_arrayi[0] == '1' ? 'checked' : '' ?>>
								<label for="alisCheckbox">Alış</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="satisCheckbox" name="yetkisatis" <?= $profil_yetkileri_arrayi[7] == '1' ? 'checked' : '' ?>>
								<label for="satisCheckbox">Satış</label>
							</div>
						</div>
						<div class="col-md-2 col-4 px-0">
							<div class="form-group">
								<input type="checkbox" id="fabrikaCheckbox" name="yetkifabrika" <?= $profil_yetkileri_arrayi[1] == '1' ? 'checked' : '' ?>>
								<label for="fabrikaCheckbox">Fabrika</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="teklifCheckbox" name="yetkiteklif" <?= $profil_yetkileri_arrayi[2] == '1' ? 'checked' : '' ?>>
								<label for="teklifCheckbox">Teklif</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="siparisCheckbox" name="yetkisiparis" <?= $profil_yetkileri_arrayi[3] == '1' ? 'checked' : '' ?>>
								<label for="siparisCheckbox">Sipariş</label>
							</div>
						</div>
						<div class="col-md-2 col-4 px-0">
							<div class="form-group">
								<input type="checkbox" id="sevkiyatCheckbox" name="sevkiyatyetki" <?= $profil_yetkileri_arrayi[10] == '1' ? 'checked' : '' ?>>
								<label for="sevkiyatCheckbox">Sevkiyat</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="duzenlemeCheckbox" name="yetkiduzenleme" <?= $profil_yetkileri_arrayi[4] == '1' ? 'checked' : '' ?>>
								<label for="duzenlemeCheckbox">Düzenleme</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="islemlerCheckbox" name="yetkiislemlerigorme" <?= $profil_yetkileri_arrayi[5] == '1' ? 'checked' : '' ?>>
								<label for="islemlerCheckbox">İşlemler</label>
							</div>
						</div>
						<div class="col-md-2 col-4 px-0">
							<div class="form-group">
								<input type="checkbox" id="toplamCheckbox" name="toplamgorme" <?= $profil_yetkileri_arrayi[8] == '1' ? 'checked' : '' ?>>
								<label for="toplamCheckbox">Toplam Görme</label>
							</div>
						</div>
						<div class="col-md-2 col-4 pe-0">
							<div class="form-group">
								<input type="checkbox" id="gelengidenCheckbox" name="gelengidenigorme" <?= $profil_yetkileri_arrayi[6] == '1' ? 'checked' : '' ?>>
								<label for="gelengidenCheckbox">Gelen Giden</label>
							</div>
						</div>
						<div class="col-md-2 col-4">
							<div class="form-group">
								<input type="checkbox" id="ofisCheckbox" name="ofisyetki" <?= $profil_yetkileri_arrayi[14] == '1' ? 'checked' : '' ?>>
								<label for="ofisCheckbox">Ofis</label>
							</div>
						</div>
						<div class="col-md-2 col-4 px-0">
							<div class="form-group">
								<input type="checkbox" id="ziyaretCheckbox" name="ziyaretyetki" <?= $profil_yetkileri_arrayi[9] == '1' ? 'checked' : '' ?>>
								<label for="ziyaretCheckbox">Ziyaretler</label>
							</div>
						</div>
                        <div class="col-md-2 col-4">
                            <div class="form-group">
                                <input type="checkbox" id="aracCheckbox" name="aracyetki" <?= $profil_yetkileri_arrayi[15] == '1' ? 'checked' : '' ?>>
                                <label for="aracCheckbox">Araçlar</label>
                            </div>
                        </div>
                        <div class="col-md-2 col-4">
                            <div class="form-group">
                                <input type="checkbox" id="sayimRaporuCheckbox" name="sayimraporu" <?= $profil_yetkileri_arrayi[16] == '1' ? 'checked' : '' ?>>
                                <label for="sayimRaporuCheckbox">Sayım Raporu</label>
                            </div>
                        </div>
                        <div class="col-md-2 col-4">
                        </div>
						<div class="col-md-2 col-4">
							<button type="submit" class="btn btn-warning btn-sm w-100" name="yetkileriguncelle">Kaydet</button>
						</div>
						<div class="col-md-2 col-4" style="text-align:right;">						
							<button type="submit" class="btn btn-secondary btn-sm w-100" name="pasiflestir">Pasifleştir</button>
						</div>
						<div class="col-md-2 col-4" style="text-align:right;">						
						<button type="submit" name="kullanicisil" class="btn btn-danger btn-sm w-100" onclick="return confirmForm('Bu kullanıcıyı geri dönüşü olmayacak şekilde sileceksiniz, emin misiniz?');">Kullanıcıyı Sil</button>
						</div>
					</div>
				</form>
			</div>
		<?php } ?>

    </div>

	<br/><br/><br/><br/><br/><br/>

    <?php include ROOT_PATH.'/template/script.php'; ?>

</body>
</html>