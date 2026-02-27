import { Asset } from './main_asset.js';
import { AssetConfiguration } from './asset_configuration.js';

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



   //Manage Asset Type Configuration

   AssetConfiguration.LoadDataTable('asset_type_list');
   AssetConfiguration.ModalAssetType('insert','add-asset-type-modal');
   AssetConfiguration.ModalAssetType('edit','edit-asset-type-modal');
   AssetConfiguration.AssetTypeValidation('asset_type_list','insert_type');
   AssetConfiguration.AssetTypeValidation('asset_type_list','update_type');
   AssetConfiguration.DeleteAssetType('asset_type_list');
   AssetConfiguration.ClearFilterCodeCategory('asset_type_list');
});
