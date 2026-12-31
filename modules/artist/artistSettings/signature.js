(function(){
    let canvas, ctx;
    let drawing = false;
    let lastX = 0, lastY = 0;

    function getPos(e){
        const rect   = canvas.getBoundingClientRect();
        const scaleX = canvas.width  / rect.width;
        const scaleY = canvas.height / rect.height;
        return {
            x: (e.clientX - rect.left) * scaleX,
            y: (e.clientY - rect.top)  * scaleY
        };
    }

    function onDown(e){
        e.preventDefault();
        drawing = true;
        if(canvas.setPointerCapture){
            try { canvas.setPointerCapture(e.pointerId); } catch(err){}
        }
        const p = getPos(e);
        lastX = p.x; lastY = p.y;
        // Draw a dot so a single tap registers
        ctx.beginPath();
        ctx.arc(p.x, p.y, Math.max(ctx.lineWidth / 2, 1.25), 0, Math.PI * 2);
        ctx.fillStyle = '#000000';
        ctx.fill();
        // Begin a fresh path for the stroke
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
    }

    function onMove(e){
        if(!drawing) return;
        e.preventDefault();
        const cur  = getPos(e);
        const midX = (lastX + cur.x) / 2;
        const midY = (lastY + cur.y) / 2;
        ctx.quadraticCurveTo(lastX, lastY, midX, midY);
        ctx.stroke();
        lastX = cur.x; lastY = cur.y;
    }

    function onUp(e){
        if(!drawing) return;
        drawing = false;
        if(canvas.releasePointerCapture){
            try { canvas.releasePointerCapture(e.pointerId); } catch(err){}
        }
    }

    function clearCanvas(){
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    function isBlank(){
        const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        for(let i = 3; i < data.length; i += 4){
            if(data[i] !== 0) return false; // found a non-transparent pixel
        }
        return true;
    }

    function getSignatureData(){
        if(isBlank()){
            return ''; // blank = clear
        }
        return canvas.toDataURL('image/png').replace(/^data:image\/png;base64,/, '');
    }

    function drawExisting(b64){
        const img = new Image();
        img.onload = function(){
            clearCanvas();
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        };
        img.src = 'data:image/png;base64,' + b64;
    }

    function setup(){
        canvas = document.getElementById('signature-canvas');
        if(!canvas) return;
        ctx = canvas.getContext('2d');
        ctx.lineCap    = 'round';
        ctx.lineJoin   = 'round';
        ctx.lineWidth  = 2.5;
        ctx.strokeStyle = '#000000';
        ctx.fillStyle   = '#000000';

        canvas.addEventListener('pointerdown',   onDown);
        canvas.addEventListener('pointermove',   onMove);
        canvas.addEventListener('pointerup',     onUp);
        canvas.addEventListener('pointerleave',  onUp);
        canvas.addEventListener('pointercancel', onUp);

        // Populate the hidden field on submit, then let the form post
        const form = canvas.closest('form');
        if(form){
            form.addEventListener('submit', function(){
                const field = document.getElementById('signature-data');
                if(field){
                    field.value = getSignatureData();
                }
            });
        }

        const clearBtn = document.getElementById('signature-clear-btn');
        if(clearBtn){
            clearBtn.addEventListener('click', clearCanvas);
        }

        // Preload the saved signature (if any)
        const existing = canvas.getAttribute('data-existing') || '';
        if(existing){
            drawExisting(existing);
        }
    }

    if(document.readyState === 'loading'){
        document.addEventListener('DOMContentLoaded', setup);
    } else {
        setup();
    }
})();
