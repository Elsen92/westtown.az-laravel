<div id="contact" class=" form-container-main">
    <div class="form-inside">
        <div class="form-container">
            <h3>{{static_get(67)}}</h3>
            <form method="POST" action="{{ route('veri.kaydet') }}">
                @csrf
                <div class="form-group">
                    <label for="name">{{static_get(68)}}</label>
                    <input type="text" id="name" name="name" placeholder=" {{static_get(69)}} " >
                </div>
                <div class="form-group">
                    <label for="phone"> {{static_get(70)}}   </label>
                    <input type="text" id="phone" name="phone" placeholder="+994 XXX XX XX  " >
                </div>

                <div class="form-group">
                    <button type="submit">{{static_get(71)}}</button>
                </div>
                <!--<p class="terms-cond">Düyməni klikləməklə,<a href="">məxfilik siyasətini</a> qəbul edir və şəxsi-->
                <!--    məlumatların istifadəsinə razılıq verirsiniz</p>-->

            </form>

        </div>
        <div class="shape-container">
            <img src="{{asset('assets/images/foto-family.png')}} " alt="">
        </div>
    </div>
</div>
