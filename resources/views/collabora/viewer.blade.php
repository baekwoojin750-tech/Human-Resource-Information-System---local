@extends('layouts.app')

@section('content')
<div class="collabora-viewer-wrapper">
    <div id="collabora-viewer-container" style="width:100%; height:100vh; display:flex; flex-direction:column;">
        <div style="flex:1; overflow:hidden;">

            <iframe 
                id="collabora-frame"
                src="{{ $collaboraUrl }}"
                style="width:100%; height:100%; border:none; overflow:hidden;"
                allow="accelerometer; camera; clipboard-read; clipboard-write; encrypted-media; fullscreen; geolocation; gyroscope; magnetometer; microphone; midi; payment; picture-in-picture; usb; xr-spatial-tracking"
            ></iframe>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const collaboraFrame = document.getElementById('collabora-frame');

        collaboraFrame.onload = function() {
            console.log('Collabora viewer loaded successfully');
        };

        collaboraFrame.onerror = function(error) {
            console.error('Error loading Collabora viewer:', error);
            showError('Failed to load Collabora Online viewer');
        };

        function showError(message) {
            const el = document.createElement('div');
            el.style.cssText = 'position:fixed;top:24px;right:24px;background:#ef4444;color:#fff;'
                + 'padding:12px 20px;border-radius:6px;font-family:sans-serif;z-index:9999;';
            el.textContent = message;
            document.body.appendChild(el);
            setTimeout(function () { el.remove(); }, 5000);
        }
    });
</script>

<style>
    .collabora-viewer-wrapper {
        width: 100%;
        height: 100vh;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }

    #collabora-viewer-container {
        background: #fff;
    }
</style>
@endsection