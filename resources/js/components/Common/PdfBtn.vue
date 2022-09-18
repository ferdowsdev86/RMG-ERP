<template>
  <button data-html2canvas-ignore="true" class="btn btn-sm btn-danger hidden-print" @mousedown="downloadFile" data-toggle="tooltip" data-placement="top" title="" data-original-title="PDF Download"><i class="fa fa-file-pdf-o"></i></button>
</template>

<script>
import html2pdf from "html2pdf.js";

export default {
  props: ["dom", "name", "avoid", "orientation"],
  methods: {
    downloadFile() {
        const me = this;

        const element = document.querySelector(me.dom);
        var opt = {
            margin: [0, 0.5],
            filename: me.name,
            html2canvas: { scale: 2, letterRendering: true },
            pagebreak: { mode: ['avoid-all', 'css', 'legacy'], avoid: me.avoid},
            // pagebreak: { avoid: 'tr'},
            jsPDF: {
                unit: 'in',
                format: 'A4',
                orientation: me.orientation
            }
        };
        html2pdf().from(element).set(opt).save();
        // html2pdf().from(element).set(opt).toPdf().get('pdf').then(function (pdf) {
        //   window.open(pdf.output('bloburl'), '_blank');
        // });
    },
  },
};
</script>
<style scoped>
    .break-before {
        page-break-before: always;
    }

    .break-after {
        page-break-after: always;
    }

    .break-avoid {
        page-break-inside: avoid;
    }

</style>