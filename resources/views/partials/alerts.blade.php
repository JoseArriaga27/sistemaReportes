@if(session('mensajeExito'))
    <div id="alertaExito" class="alert alert-success alert-dismissible fade show">
        {{ session('mensajeExito') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div id="alertaError" class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div id="alertaWarning" class="alert alert-warning alert-dismissible fade show">
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('info'))
    <div id="alertaInfo" class="alert alert-info alert-dismissible fade show">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<script>
    setTimeout(function() {
        let alertaExito = document.getElementById('alertaExito');
        if (alertaExito) {
            alertaExito.style.transition = "opacity 0.5s";
            alertaExito.style.opacity = "0";

            setTimeout(() => {
                alertaExito.remove();
            }, 500);
        }

        let alertaError = document.getElementById('alertaError');
        if (alertaError) {
            alertaError.style.transition = "opacity 0.5s";
            alertaError.style.opacity = "0";

            setTimeout(() => {
                alertaError.remove();
            }, 500);
        }

        let alertaWarning = document.getElementById('alertaWarning');
        if (alertaWarning) {
            alertaWarning.style.transition = "opacity 0.5s";
            alertaWarning.style.opacity = "0";

            setTimeout(() => {
                alertaWarning.remove();
            }, 500);
        }
        
        let alertaInfo = document.getElementById('alertaInfo');
        if (alertaInfo) {
            alertaInfo.style.transition = "opacity 0.5s";
            alertaInfo.style.opacity = "0";

            setTimeout(() => {
                alertaInfo.remove();
            }, 500);
        }

    }, 3000);
</script>