@php($googlePlacesKey = \Illuminate\Support\Facades\DB::table('systemflag')->where('name', 'googleMapApiKey')->value('value'))
@if ($googlePlacesKey)
<style>
.td-place-wrapper{position:relative;width:100%}.td-place-suggestions{position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid #ddd;border-radius:4px;box-shadow:0 4px 12px #0002;z-index:99999;max-height:250px;overflow-y:auto;display:none}.td-place-item{display:block;width:100%;padding:10px 12px;background:#fff;color:#333;border:0;border-bottom:1px solid #eee;text-align:left;font-size:14px;cursor:pointer}.td-place-item:hover,.td-place-item:focus,.td-place-item.td-place-active{background:#e8f0fe}.td-place-branding{position:sticky;bottom:0;padding:8px 12px;text-align:right;background:#fff;color:#5e5e5e;font:400 12px sans-serif;white-space:nowrap}
</style>
<script>window.tdPlacesFields = @json($fields);</script>
<script src="{{ asset('js/google-places.js') }}?v=2"></script>
<script async src="https://maps.googleapis.com/maps/api/js?key={{ rawurlencode($googlePlacesKey) }}&libraries=places&loading=async&callback=initTdPlaces&v=weekly"></script>
@endif
