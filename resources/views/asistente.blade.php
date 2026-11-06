<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Asistente de citas</title>
  <style>
    body{font-family:sans-serif;background:#0f172a;color:#e2e8f0;margin:0}
    #box{max-width:640px;margin:30px auto;background:#172033;border-radius:12px;padding:16px}
    #chat{min-height:320px;display:flex;flex-direction:column;gap:8px}
    .bot{background:#0f172a;padding:10px 14px;border-radius:10px;max-width:85%}
    .yo{background:#2dd4bf;color:#042f2e;padding:8px 14px;border-radius:20px;align-self:flex-end}
    .op{display:flex;gap:6px;flex-wrap:wrap}
    .op button{background:none;border:1px solid #2dd4bf;color:#2dd4bf;border-radius:20px;padding:6px 14px;cursor:pointer}
  </style>
</head>
<body>
<div id="box">
  <h2>Asistente de citas</h2>
  <div id="chat"></div>
</div>
<script>
const chat = document.getElementById('chat');
const token = document.querySelector('meta[name=csrf-token]').content;

function add(cls, txt){
  const d = document.createElement('div'); d.className = cls; d.textContent = txt;
  chat.appendChild(d); return d;
}
async function enviar(accion, id, texto){
  if (texto) add('yo', texto);
  const r = await fetch('/asistente', {
    method:'POST',
    headers:{'Content-Type':'application/json','X-CSRF-TOKEN':token,'Accept':'application/json'},
    body: JSON.stringify({accion, id})
  });
  const j = await r.json();
  add('bot', j.respuesta);
  const op = document.createElement('div'); op.className = 'op';
  j.opciones.forEach(o => {
    const b = document.createElement('button'); b.textContent = o.texto;
    b.onclick = () => { op.remove(); enviar(o.accion, o.id, o.texto); };
    op.appendChild(b);
  });
  chat.appendChild(op);
}
enviar('menu');
</script>
</body>
</html>