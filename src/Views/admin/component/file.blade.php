<div class="fileUpload-zone">
    <div class="crop-view-popup d-block">
        <div class="view-cropper">
            <div class="fileUpload-detail" id="fileUpload-preview-{{ $key }}">
                @if (!empty($fileDetail['file']))
                    <div class="file-container">
                         <p class="file-name">
                                <a href="{{ upload($fileDetail['upload'], $fileDetail['file']) }}" target="_blank">
                                    {{ basename($fileDetail['file']) }}
                                </a>
                            </p>
                    </div>
                @else
                    <!-- Hiển thị nếu không có file nào được tải lên -->
                    <p>No file uploaded</p>
                @endif
            </div>
        </div>
    </div>
    <div class="file-upload">
        <label class="fileUpload-file" id="file-zone-{{ $key }}" for="file-zone-{{ $key }}">
            <input type="file" class="file-zone-{{ $key }}" name="file-{{ $key }}"
                id="file-zone-{{ $key }}">
            <input type="hidden" class="cropFile" name="cropFile-{{ $key }}"
                id="cropFile-{{ $key }}">
            {{-- <i class="ti ti-cloud-upload"></i>
            <p class="fileUpload-drop">Kéo và thả file vào đây</p> --}}
            {{-- <p class="fileUpload-or">Hoặc</p> --}}
            {{-- <p class="fileUpload-choose btn btn-sm">Chọn file</p> --}}
        </label>
        <div class="fileUpload-dimension">{{ $fileDetail['dimension'] }}</div>
    </div>
</div>
