@extends('layouts.app')

@section('title', 'AI Upscaler')

@section('content')
<div class="card glass-card" style="padding:30px;">
  <div class="header" style="margin-bottom:20px;">
    <h4 style="font-size:22px;font-weight:bold;">AI Image Upscaler</h4>
  </div>

  <div class="content">
    <form action="{{ route('upscale.store') }}" method="POST" enctype="multipart/form-data" style="max-width:1000px;margin:auto;">
      @csrf
      <div style="display:flex;gap:70px;align-items:flex-start;flex-wrap:wrap;">

        <!-- LEFT SIDE -->
        <div style="flex:1;min-width:320px;">
          <label style="font-weight:bold;display:block;margin-bottom:8px; color:black">Select Images</label>
          <input type="file" name="images[]" id="imageInput" multiple required
                 style="margin-bottom:30px;width:100%;padding:12px;border:1px solid #ccc;border-radius:8px;">

          <label for="scaleRange" style="font-weight:bold;display:block;margin-bottom:8px;color:black">Upscale Strength:</label>
          <input type="range" id="scaleRange" name="scale" min="2" max="8" step="1" value="4" 
                 oninput="updateScaleLabel(this.value)"
                 style="width:100%;margin-bottom:10px;">
          <div id="scaleLabel" style="text-align:center;margin-bottom:10px;font-weight:bold;font-size:16px;">4×</div>

          <p style="font-size:13px;color:black;text-align:center;margin-top:0;margin-bottom:20px;">
            Adjust upscale level (2× for light, 8× for extreme detail)
          </p>

          <button type="submit" style="
              background-color:#007bff;
              color:white;
              border:none;
              padding:14px 26px;
              border-radius:10px;
              cursor:pointer;
              font-weight:bold;
              font-size:15px;
              width:100%;
              box-shadow:0 2px 6px rgba(0,0,0,0.15);
              transition:background 0.2s, transform 0.2s;">
              Upscale
          </button>
        </div>

        <!-- RIGHT SIDE: Preview -->
        <div style="flex:1;min-width:320px;text-align:center;">
          <label style="font-weight:bold;display:block;margin-bottom:8px;color:black">Image Preview</label>
          <div id="previewContainer" style="
              margin-top:10px;
              border:2px dashed #ccc;
              border-radius:10px;
              padding:20px;
              background-color:#fafafa;
              min-height:220px;">
            <p style="color:#777;margin-top:60px;">No image selected</p>
          </div>
        </div>

      </div>
    </form>
  </div>
</div>

<!-- JS -->
<script>
function updateScaleLabel(val) {
    const allowed = [2, 3, 4, 6, 8];
    let closest = allowed.reduce((prev, curr) =>
        Math.abs(curr - val) < Math.abs(prev - val) ? curr : prev
    );
    document.getElementById('scaleLabel').textContent = closest + '×';
    document.getElementById('scaleRange').value = closest;
}

document.getElementById('imageInput').addEventListener('change', function(event) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = ''; // Clear old previews

    if (event.target.files.length === 0) {
        container.innerHTML = '<p style="color:#777;margin-top:60px;">No image selected</p>';
        return;
    }

    // Create grid layout
    container.style.display = 'grid';
    container.style.gridTemplateColumns = 'repeat(2, 1fr)';
    container.style.gap = '15px';
    container.style.justifyItems = 'center';
    container.style.alignItems = 'center';

    [...event.target.files].forEach(file => {
        if (!file.type.startsWith('image/')) return;

        const wrapper = document.createElement('div');
        wrapper.style.width = '100%';
        wrapper.style.display = 'flex';
        wrapper.style.justifyContent = 'center';

        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.width = '100%';
        img.style.maxWidth = '180px';
        img.style.height = '180px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = '10px';
        img.style.border = '1px solid #ddd';
        img.style.backgroundColor = '#fff';
        img.onload = () => URL.revokeObjectURL(img.src);

        wrapper.appendChild(img);
        container.appendChild(wrapper);
    });
});
</script>
@endsection
