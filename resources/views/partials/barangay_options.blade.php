<option value="">-- Select Barangay --</option>
@foreach(['Baucan Norte','Baucan Sur','Boctol','Boyog Norte','Boyog Proper','Boyog Sur','Cabad','Candasig','Cantalid','Cantomimbo','Cogon','Datag Norte','Datag Sur','Del Carmen Este (DCE)','Del Carmen Norte (DCN)','Del Carmen Sur (DCS)','Del Carmen Weste (DCW)','Del Rosario','Dorol','Haguilanan Grande','Hanopol Este','Hanopol Norte','Hanopol Weste','Magsija','Maslog','Sagasa','Sal-ing','San Isidro','San Roque','Santo Niño','Tagustusan'] as $brgy)
    <option value="{{ $brgy }}" {{ (isset($selected) && $selected == $brgy) ? 'selected' : '' }}>{{ $brgy }}</option>
@endforeach
