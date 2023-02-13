<form action="{{ route('backsite.tags.update', ['id' => $data->id]) }}" method="post"
    onkeydown="return event.key != 'Enter';" id="form-edit-tags">
    @method('PUT')
    @csrf
    <div class="message"></div>
    <div class="row mb-3">
        <label class="col-form-label col-lg-2">
            Nama <span class="text-danger">*</span>
        </label>
        <div class="col-lg-10">
            <div class="form-control-feedback">
                <input type="text" class="form-control" name="name" placeholder="Nama Tag"
                    value="{{ old('name', $data->name) }}">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-form-label col-lg-2">
            Pilih Domain <span class="text-danger">*</span>
        </label>
        <div class="col-lg-10">
            <div class="form-control-feedback">
                <select id="domain" class="form-control select" name="domain[]" multiple="multiple">
                    <option></option>
                    @foreach ($domains as $item)
                        <option value="{{ $item['id'] }}" selected>
                            {{ $item['text'] }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</form>
