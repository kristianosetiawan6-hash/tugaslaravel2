@extends('layout.app')

@section('content')

<style>

    body{
        background: #f3f4f6;
        font-family: Arial, sans-serif;
    }

    /* HERO */

    .hero{
        background: linear-gradient(to right, #111827, #1f2937);
        color: white;
        padding: 80px 20px;
        text-align: center;
    }

    .hero h1{
        font-size: 42px;
        margin-bottom: 15px;
    }

    .hero p{
        font-size: 18px;
    }

    /* LOGIN */

    .login-box{
        background: white;
        width: 100%;
        max-width: 400px;
        margin: 40px auto;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .login-box h2{
        text-align: center;
        margin-bottom: 20px;
        color: #111827;
    }

    .input-group{
        margin-bottom: 15px;
    }

    .input-group label{
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
    }

    .input-group input{
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
    }

    .btn-login{
        width: 100%;
        padding: 12px;
        border: none;
        background: #2563eb;
        color: white;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
    }

    .btn-login:hover{
        background: #1d4ed8;
    }

    #notif{
        text-align: center;
        margin-top: 15px;
        font-weight: bold;
    }

    /* SHOWROOM */

    .container{
        padding: 50px;
    }

    .title{
        font-size: 35px;
        color: #111827;
    }

    .grid{
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
        gap: 25px;
    }

    .card{
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .card:hover{
        transform: translateY(-5px);
    }

    .card img{
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .card-body{
        padding: 20px;
    }

    .card-body h3{
        margin-bottom: 10px;
    }

    .harga{
        color: #2563eb;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .btn{
        display: inline-block;
        margin-top: 10px;
        padding: 10px 16px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn:hover{
        background: #1d4ed8;
    }

    /* SHOWROOM DISEMBUNYIKAN */

    #mobil{
        display: none;
    }

</style>

<!-- HERO -->

<section class="hero">

    <h1>Showroom Mobil Premium</h1>

    <p>
        Login terlebih dahulu untuk melihat daftar mobil premium
    </p>

</section>

<!-- LOGIN -->

<div class="login-box" id="loginBox">

    <h2>Login Showroom</h2>

    <div class="input-group">
        <label>Email</label>

        <input type="email"
               id="email"
               placeholder="Masukkan email">
    </div>

    <div class="input-group">
        <label>Password</label>

        <input type="password"
               id="password"
               placeholder="Masukkan password">
    </div>

    <button class="btn-login" onclick="loginShowroom()">
        Login
    </button>

    <p id="notif"></p>

</div>

<!-- SHOWROOM -->

<div class="container" id="mobil">

    <!-- HEADER SHOWROOM -->

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:40px;">

        <h2 class="title">
            Daftar Mobil mewah dam keren 
        </h2>

        <button class="btn" onclick="logoutShowroom()">
            Logout
        </button>

    </div>

    <!-- GRID MOBIL -->

    <div class="grid">

        <!-- Toyota Supra -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d">

            <div class="card-body">
                <h3>Toyota Supra</h3>

                <p class="harga">Rp 850.000.000</p>

                <p>Mobil sport Jepang performa tinggi dan cocok untuk balapan .</p>

                <button class="btn"
                onclick="showDetail(
                'Toyota Supra',
                '3000 CC',
                '2022',
                'Mobil sport Jepang modern dan cepat.'
                )">
                    Detail
                </button>
            </div>
        </div>

        <!-- Porsche Panamera -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70">

            <div class="card-body">
                <h3>Porsche Panamera</h3>

                <p class="harga">Rp 2.500.000.000</p>

                <p>Sedan premium ganteng dan sporty,beli ini bakal di lirik.</p>

                <button class="btn"
                onclick="showDetail(
                'Porsche Panamera',
                '2900 CC',
                '2021',
                'Sedan premium dengan performa tinggi.'
                )">
                    Detail
                </button>
            </div>
        </div>

        <!-- Chevrolet Camaro -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7">

            <div class="card-body">
                <h3>Chevrolet Camaro</h3>

                <p class="harga">Rp 1.200.000.000</p>

                <p>Muscle car sporty premium dan cocok yang bikin ganteng .</p>

                <button class="btn"
                onclick="showDetail(
                'Chevrolet Camaro',
                '6200 CC',
                '2020',
                'Mobil Amerika dengan tenaga besar.'
                )">
                    Detail
                </button>
            </div>
        </div>

        <!-- Lamborghini Aventador -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341">

            <div class="card-body">
                <h3>Lamborghini Aventador</h3>

                <p class="harga">Rp 8.500.000.000</p>

                <p>Supercar Italia performa tinggi dan terkencang.</p>

                <button class="btn"
                onclick="showDetail(
                'Lamborghini Aventador',
                '6500 CC',
                '2022',
                'Supercar dengan desain agresif dan cepat.'
                )">
                    Detail
                </button>
            </div>
        </div>

        <!-- Audi R8 -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1502161254066-6c74afbf07aa">

            <div class="card-body">
                <h3>Audi R8</h3>

                <p class="harga">Rp 4.500.000.000</p>

                <p>Mobil sport premium Jerman dan suara gahar.</p>

                <button class="btn"
                onclick="showDetail(
                'Audi R8',
                '5200 CC',
                '2021',
                'Mobil premium dengan mesin V10.'
                )">
                    Detail
                </button>
            </div>
        </div>

        <!-- Porsche 911 -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1511919884226-fd3cad34687c">

            <div class="card-body">
                <h3>Porsche 911</h3>

                <p class="harga">Rp 3.800.000.000</p>

                <p>Sport car tercepat dan terkeren.</p>

                <button class="btn"
                onclick="showDetail(
                'Porsche 911',
                '3800 CC',
                '2022',
                'Mobil sport premium klasik modern.'
                )">
                    Detail
                </button>
            </div>
        </div>

    </div>

</div>

<script>

    // LOGIN

    function loginShowroom(){

        let email = document.getElementById("email").value.trim();
        let password = document.getElementById("password").value.trim();

        let notif = document.getElementById("notif");

        let akunEmail = "kristianosetiawan6@gmail.com";
        let akunPassword = "vinoanakbaik233";

        // LOGIN BERHASIL

        if(email === akunEmail && password === akunPassword){

            notif.style.color = "green";
            notif.innerHTML = "Login berhasil";

            // LOGIN HILANG
            document.getElementById("loginBox").style.display = "none";

            // SHOWROOM TAMPIL
            document.getElementById("mobil").style.display = "block";

        }

        // LOGIN GAGAL

        else{

            notif.style.color = "red";
            notif.innerHTML = "Email atau password salah";

        }

    }

    // LOGOUT

    function logoutShowroom(){

        // showroom hilang
        document.getElementById("mobil").style.display = "none";

        // login muncul lagi
        document.getElementById("loginBox").style.display = "block";

        // kosongkan input
        document.getElementById("email").value = "";
        document.getElementById("password").value = "";

        // hapus notif
        document.getElementById("notif").innerHTML = "";

        // kembali ke atas
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }

    // DETAIL MOBIL

    function showDetail(nama, cc, tahun, deskripsi){

        alert(
            "Nama Mobil : " + nama + "\n\n" +
            "CC Mesin : " + cc + "\n" +
            "Tahun : " + tahun + "\n\n" +
            "Deskripsi : " + deskripsi
        );

    }

</script>

@endsection