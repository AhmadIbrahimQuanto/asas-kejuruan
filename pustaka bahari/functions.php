    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "pustaka_21");

    // QUERY
    function query($query){
        global $conn;
        $result = mysqli_query($conn, $query);
        $rows = [];
        while($row = mysqli_fetch_assoc($result)){
            $rows[] = $row;
        }
        return $rows;
    }

    // LOGIN
    function login_admin($data){
        global $conn;

        $email = mysqli_real_escape_string($conn, $data['email']);
        $password = $data['password'];

        $query = "SELECT * FROM users WHERE email='$email' AND role='admin'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) === 1){
            $user = mysqli_fetch_assoc($result);

            if($user['password'] == $password){
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                return $user['role'];
            }
        }

        return false;
    }

    function login_user($data){
        global $conn;

        $nisn = mysqli_real_escape_string($conn, $data['nisn']);
        $password = $data['password'];

        $query = "SELECT * FROM users WHERE nisn='$nisn' AND role='user'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) === 1){
            $user = mysqli_fetch_assoc($result);

            if($user['password'] == $password){
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nisn'] = $user['nisn'];
                return $user['role'];
            }
        }

        return false;
    }

    // REGISTER
    function register($data, $file = null){
        global $conn;

        $nama_lengkap = mysqli_real_escape_string($conn, $data['nama_lengkap']);
        $email = mysqli_real_escape_string($conn, $data['email']);
        $password = mysqli_real_escape_string($conn, $data['password']);
        $nisn = mysqli_real_escape_string($conn, $data['nisn']);
        $nis = mysqli_real_escape_string($conn, $data['nis']);
        $kelas = mysqli_real_escape_string($conn, $data['kelas']);
        $profil = "default-profile.png";

        // Handle profile picture upload
        if($file && $file['profil']['error'] !== 4) {
            if($file['profil']['error'] === 0) {
                $namaFile = $file['profil']['name'];
                $tmp = $file['profil']['tmp_name'];
                $ekstensiValid = ['jpg', 'jpeg', 'png'];
                $ekstensiFile = explode('.', $namaFile);
                $ekstensiFile = strtolower(end($ekstensiFile));
                
                if(in_array($ekstensiFile, $ekstensiValid)) {
                    $namaFileBaru = uniqid() . '.' . $ekstensiFile;
                    $folder_profil = __DIR__ . '/img/profil/';
                    
                    if(!is_dir($folder_profil)) {
                        mkdir($folder_profil, 0777, true);
                    }
                    
                    if(move_uploaded_file($tmp, $folder_profil . $namaFileBaru)) {
                        $profil = $namaFileBaru;
                    }
                }
            }
        }

        // Cek nama_lengkap/email sudah ada
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE nama_lengkap='$nama_lengkap' OR email='$email' OR nisn='$nisn' OR nis='$nis' OR kelas='$kelas'");
        if(mysqli_num_rows($cek) > 0){
            return 0;
        }

        $profil = mysqli_real_escape_string($conn, $profil);
        mysqli_query($conn, "INSERT INTO users (nis, nisn, nama_lengkap, kelas, email, password, role, profil) VALUES ('$nis', '$nisn', '$nama_lengkap','$kelas','$email','$password', 'user', '$profil')");

        return mysqli_affected_rows($conn);
    }

    // TAMBAH
    function tambah($data, $file){
        global $conn;
        $no_buku = htmlspecialchars($data['no_buku']);
        $pengarang = htmlspecialchars($data['pengarang']);
        $judul_buku = htmlspecialchars($data['judul_buku']);
        $tahun_terbit = htmlspecialchars($data['tahun_terbit']);


        // Cek apakah ada file yang diupload
        if($file['cover_buku']['error'] === 4) {
            echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
            return false;
        }

        $namaFile = $file['cover_buku']['name'];
        $tmp = $file['cover_buku']['tmp_name'];
        
        // Cek ekstensi file yang diperbolehkan
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensiFile = explode('.', $namaFile);
        $ekstensiFile = strtolower(end($ekstensiFile));
        
        if(!in_array($ekstensiFile, $ekstensiValid)) {
            echo "<script>alert('Yang anda upload bukan gambar! Format yang diperbolehkan: JPG, JPEG, PNG, WEBP');</script>";
            return false;
        }

        // Generate nama file unis agar tidak bentrok
        $namaFileBaru = uniqid() . '.' . $ekstensiFile;

        // Buat folder img jika belum ada
        $folder_img = __DIR__ . '/img/';
        if(!is_dir($folder_img)) {
            mkdir($folder_img, 0777, true);
        }

        // Upload file
        if(move_uploaded_file($tmp, $folder_img . $namaFileBaru)) {
            mysqli_query($conn, "INSERT INTO buku VALUES ('', '$no_buku', '$judul_buku', '$pengarang','$tahun_terbit','$namaFileBaru')");
            return mysqli_affected_rows($conn);
        } else {
            echo "<script>alert('Gagal upload gambar! Periksa folder img dan izin write.');</script>";
            return false;
        }
    }

    // EDIT
    function edit($data, $file){
        global $conn;

        $id = $data['id'];
        $no_buku = mysqli_real_escape_string($conn, $data['no_buku']);
        $pengarang = mysqli_real_escape_string($conn, $data['pengarang']);
        $judul_buku = mysqli_real_escape_string($conn, $data['judul_buku']);
        $tahun_terbit = mysqli_real_escape_string($conn, $data['tahun_terbit']);
        
        // Ambil gambar lama
        $querygambar = "SELECT cover_buku FROM buku WHERE id=$id";
        $resultgambar = mysqli_query($conn, $querygambar);
        $gambarLama = mysqli_fetch_assoc($resultgambar)['cover_buku'];

        $gambar = "";
        
        // Gunakan path absolut
        $folder_img = __DIR__ . '/img/';
        
        if($file['cover_buku']['error'] !== 4) {
            $namaFile = $file['cover_buku']['name'];
            $tmp = $file['cover_buku']['tmp_name'];
            
            // Cek ekstensi
            $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
            $ekstensiFile = explode('.', $namaFile);
            $ekstensiFile = strtolower(end($ekstensiFile));
            
            if(in_array($ekstensiFile, $ekstensiValid)) {
                $namaFileBaru = uniqid() . '.' . $ekstensiFile;
                
                // Buat folder jika belum ada
                if(!is_dir($folder_img)) {
                    mkdir($folder_img, 0777, true);
                }
                
                if(move_uploaded_file($tmp, $folder_img . $namaFileBaru)) {
                    // Hapus gambar lama
                    if($gambarLama && file_exists($folder_img . $gambarLama)) {
                        unlink($folder_img . $gambarLama);
                    }
                    $namaFileBaru = mysqli_real_escape_string($conn, $namaFileBaru);
                    $gambar = ", cover_buku='$namaFileBaru'";
                }
            }
        }

        $query = "UPDATE buku SET
            no_buku='$no_buku',
            judul_buku='$judul_buku',
            pengarang='$pengarang',
            tahun_terbit='$tahun_terbit'"
            . $gambar .
            " WHERE id=$id";

        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }

    // HAPUS
    function hapus($id){
        global $conn;
        
        // Ambil nama gambar untuk dihapus
        $querygambar = "SELECT cover_buku FROM buku WHERE id=$id";
        $resultgambar = mysqli_query($conn, $querygambar);
        $gambar = mysqli_fetch_assoc($resultgambar)['cover_buku'];
        
        // Hapus file gambar dengan path absolut
        $folder_img = __DIR__ . '/img/';
        if($gambar && file_exists($folder_img . $gambar)) {
            unlink($folder_img . $gambar);
        }
        
        mysqli_query($conn, "DELETE FROM buku WHERE id=$id");
        return mysqli_affected_rows($conn);
    }
    ?>