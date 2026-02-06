<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        nav,
        nav.bg-white,
        nav .bg-white,
        nav .dark\:bg-gray-800 {
            background-color: #f0f0f0 !important;
        }

        nav.border-b,
        nav .border-gray-100,
        nav .dark\:border-gray-700 {
            border-color: #f0f0f0 !important;
        }
        .felhasznalo {
    font-size: 32px;
    font-weight: 700;
    color: #16181a;
    margin: 20px 0;
    padding: 15px 0;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    text-align: center;
    font-family: "DM Serif Text", serif;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
    background: none;
    transition: color 0.3s ease, text-shadow 0.3s ease;
    margin-bottom: 2%;
    margin-top: 2.2%;
}
.main-content input[type="text"] {
    width: 15%;
    max-width: 350px;
    font-size: 16px;
    padding: 10px;
    margin-bottom: 5px;
    text-align: center;
}
.main-content button {
    
width: 12%;
    display: inline-block;
    margin-top: 10px;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: bold;
    text-transform: uppercase;
    color: #ffffff;
    background-color: #2a2828;
    border: 2px solid #ffffff;
    border-radius: 8px;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.7s ease;
}
    </style>

    <div class="page-wrap">
        <header class="header">
            <div class="header-content">
               
                <button class="menu-toggle" aria-label="Menu megnyitasa">&#9776;</button>
            </div>

            <!-- Menu -->
            <nav class="menu">
                <ul>
                    <li class="sor">
                        <form action="admin.php" method="post">
                            <input type="submit" value="Adminisztracio">
                        </form>
                    </li>
                    <li class="sor">
                        <form action="fooldal.php" method="post">
                            <input type="submit" value="Lekerdezes/Beiras">
                        </form>
                    </li>
                    <li class="sor">
                        <form action="beirasLeker.php" method="post">
                            <input type="submit" value="Beirasok visszakeresese">
                        </form>
                    </li>
                    <li class="sor">
                        <form action="tabla.php" method="post">
                            <input type="submit" value="Kijott buntetesek">
                        </form>
                    </li>
                    <li class="sor">
                        <form action="nyomtatas.php" method="post">
                            <input type="submit" value="Adatok nyomtatasa">
                        </form>
                    </li>
                    <li class="sor">
                        <form action="fptorolnevelo.php" method="post">
                            <input type="submit" value="Feketepontok nullazasa">
                        </form>
                    </li>
                </ul>
            </nav>
        </header>

        <div class="main-content">
            <p class="felhasznalo">Lekérdezés-Beírások</p>
            <form method="POST" action="{{ route('dashboard.search') }}">
                @csrf
                <input style="border: black 1px solid;" type="text" name="nev" id="nev" placeholder="Diak neve">
                <br>
                <button type="submit">Lekerdezes</button>
            </form>   

                @if (!empty($hiba))
                    <p style="color:red; margin-top:20px;">{{ $hiba }}</p>
                @endif
               
            @if (!empty($talalat_nev))
                <h2 style="margin-top:30px;">Keresett név: {{ $talalat_nev }}</h2>

        @if($inspections->isEmpty())
            <p>Nincs beírás</p>
        @else
        <table style="margin:20px auto; border-collapse:collapse;">
            <tr>
                <th>Beírás</th>
                <th>Beíró</th>
                <th>Dátum</th>
            </tr>

            @foreach($inspections as $insp)
            <tr>
                <td>{{ $insp->record }}</td>
                <td>{{ $insp->recorder->name }}</td>
                <td>{{ $insp->date }}</td>
            </tr>
            @endforeach
        </table>
        @endif

        <hr style="margin:40px 0;">

    @php
    // Lekérdezzük a bejelentkezett felhasználó role-jait
    $roles = DB::table('user_role')->where('userid', auth()->id())->pluck('roleid')->toArray();
@endphp

@if(array_intersect($roles, [1, 2, 4]))
    <h3>Új beírás rögzítése</h3>
    <form method="POST" action="{{ route('inspection.store') }}">
        @csrf
        <input type="hidden" name="recordedid" value="{{ $user->id }}"> {{-- a keresett diák ID-ja --}}
        <input type="hidden" name="roomid" value="{{ $user->roomid }}">
        <textarea name="record" required placeholder="Beírás szövege"></textarea>
        <button type="submit">Beírás mentése</button>
    </form>
@endif





        @endif
        </div>    
    </div>

    <script>

        const toggleButton = document.querySelector('.menu-toggle');
        const menu = document.querySelector('.menu');
        const mainContent = document.querySelector('.main-content'); 

        toggleButton.addEventListener('click', () => {
        if (!menu.classList.contains('show')) {
            menu.style.transition = 'transform 0.5s ease-in-out';
            menu.style.transform = 'translateY(0)';
            menu.classList.add('show');

            mainContent.style.transition = 'transform 0.5s ease-in-out';
            mainContent.style.transform = 'translateY(380px)'; 
        }
        else
        {
            menu.style.transition = 'transform 0.5s ease-in-out';
            menu.style.transform = 'translateY(-100%)';
            menu.classList.remove('show');

            mainContent.style.transition = 'transform 0.5s ease-in-out';
            mainContent.style.transform = 'translateY(0)';
        }
});

</script>
</x-app-layout>
