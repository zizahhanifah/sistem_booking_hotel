<x-guest-layout>
    <div style="
        text-align: center;
        padding: 2rem;
        margin: 50px auto; /* Memberi jarak atas */
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        width: 80%;
        max-width: 400px;
    ">
        <h2 style="color: #333; margin-bottom: 20px;">Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div style="margin-bottom: 15px; text-align: left;">
                <label style="display:block; color: #333;">Email</label>
                <input type="email" name="email" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 15px; text-align: left;">
                <label style="display:block; color: #333;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
            </div>

            <button type="submit" style="
                background: #333; 
                color: white; 
                padding: 10px 20px; 
                border: none; 
                border-radius: 5px; 
                cursor: pointer;
                width: 100%;
            ">Log in</button>
        </form>
    </div>
</x-guest-layout>