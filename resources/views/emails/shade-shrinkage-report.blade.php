@component('mail::message')

# Dear all,

Please see the ERP Shade and Shrinkage report below:

@component('mail::panel')
**Buyer :** {{ $data['gate']->buyer_name ?? 'N/A' }}  
**Style :** {{ $styles }}  
**Season :** {{ $seasons }}  
**Color :** {{ $data['clr_name'] ?? 'N/A' }}  
**PKG :** {{ $data['gate']->packages ?? 'N/A' }}, 
**Roll :** {{ $rollCount }}<br>
**Wash Program :** {{ $data['is_wash'] ? 'WASH' : 'NON-WASH' }}

<br>

**ORDER NO :** {{ $data['orders'] ?? 'N/A' }}

<br>

**Fabric Supplier :** {{ $data['gate']->supplier_name ?? 'N/A' }}
@endcomponent

Thanks & Regards,

<br><br>

**Cuttingedge Industries Limited**

<br><br>

# [NB: This is an automated email from MBM ERP.]

@endcomponent