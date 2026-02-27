import { Asset } from './main_asset.js';

$(document).ready(function () {
    $.ajaxSetup({
       headers: {
          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
       }
    });

    Asset.AddAssetValidation();
    Asset.InitializeDatatable();
    Asset.DeleteAssetAttachment();
    Asset.AssetCapacityLoad();
});