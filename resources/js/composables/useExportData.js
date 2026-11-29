/**
 * useExportData — Client-side helpers for data export in the admin dashboard.
 *
 * CSV download is primarily handled server-side by LiveClientsTable::exportCsv(),
 * but this module provides client-side utilities for:
 *   - Triggering the Livewire CSV export
 *   - Building ad-hoc CSV blobs from JS data
 *   - Clipboard copy of formatted tables
 *   - Print-friendly view
 */

import { formatCurrency, formatDate, formatPhoneNumber, formatCardNumber } from './useFormatters';

// ─── CSV Injection Protection ────────────────────────────────

const DANGEROUS_CHARS = [ '=', '+', '-', '@', '\t', '\r' ];

/**
 * Sanitize a single CSV cell to prevent formula injection.
 * @param {*} value
 * @returns {string}
 */
function sanitizeCell( value ) {
    const str = String( value ?? '' );
    if ( str.length && DANGEROUS_CHARS.includes( str[ 0 ] ) ) {
        return "'" + str;
    }
    return str;
}

// ─── CSV Builder ─────────────────────────────────────────────

/**
 * Convert rows to a UTF-8 CSV Blob with BOM for Excel Arabic support.
 *
 * @param {string[]}   headers  Column header labels
 * @param {any[][]}    rows     Array of row arrays
 * @param {object}     opts
 * @param {boolean}    opts.sanitize  Apply CSV injection protection (default: true)
 * @returns {Blob}
 */
export function buildCsvBlob( headers, rows, { sanitize = true } = {} ) {
    const BOM = '\uFEFF'; // UTF-8 BOM for Excel
    const escape = ( v ) => {
        let s = sanitize ? sanitizeCell( v ) : String( v ?? '' );
        if ( s.includes( '"' ) || s.includes( ',' ) || s.includes( '\n' ) ) {
            s = '"' + s.replace( /"/g, '""' ) + '"';
        }
        return s;
    };

    const lines = [
        headers.map( escape ).join( ',' ),
        ...rows.map( row => row.map( escape ).join( ',' ) ),
    ];

    return new Blob( [ BOM + lines.join( '\r\n' ) ], { type: 'text/csv;charset=utf-8' } );
}

/**
 * Trigger a browser download from a Blob.
 * @param {Blob}   blob
 * @param {string} filename
 */
export function downloadBlob( blob, filename ) {
    const url = URL.createObjectURL( blob );
    const a = document.createElement( 'a' );
    a.href = url;
    a.download = filename;
    document.body.appendChild( a );
    a.click();
    setTimeout( () => {
        document.body.removeChild( a );
        URL.revokeObjectURL( url );
    }, 100 );
}

// ─── Client Export Presets ────────────────────────────────────

/**
 * Export an array of client objects to CSV and download.
 *
 * @param {object[]} clients  Array of client-like objects
 * @param {object}   opts
 * @param {string}   opts.filename   Override download filename
 * @param {boolean}  opts.includeCard  Include card details (default: false)
 */
export function exportClientsCsv( clients, { filename, includeCard = false } = {} ) {
    const headers = [
        '#',
        'الاسم',
        'الرقم الوطني',
        'الهاتف',
        'الخطوة',
        'حالة البطاقة',
        'نشط',
        'محظور',
        'تاريخ الإنشاء',
    ];

    if ( includeCard ) {
        headers.push( 'رقم البطاقة', 'انتهاء البطاقة' );
    }

    const rows = clients.map( ( c, i ) => {
        const row = [
            i + 1,
            c.first_name ?? '',
            c.national_number ?? '',
            formatPhoneNumber( c.phone ),
            c.end_point ?? 0,
            c.card_approval_status ?? '-',
            c.active ? 'نعم' : 'لا',
            c.blocked ? 'نعم' : 'لا',
            formatDate( c.created_at, { hour: undefined, minute: undefined } ),
        ];

        if ( includeCard ) {
            row.push(
                formatCardNumber( c.visa_number, false ),
                `${ c.visa_end_month ?? '' }/${ c.visa_end_year ?? '' }`,
            );
        }

        return row;
    } );

    const name = filename
        || `clients_${ new Date().toISOString().slice( 0, 19 ).replace( /[T:]/g, '-' ) }.csv`;

    const blob = buildCsvBlob( headers, rows );
    downloadBlob( blob, name );
}

// ─── Clipboard Copy ──────────────────────────────────────────

/**
 * Copy the visible table to clipboard as tab-separated text.
 *
 * @param {string} tableSelector  CSS selector for the <table>
 * @returns {Promise<boolean>}   true if copy succeeded
 */
export async function copyTableToClipboard( tableSelector ) {
    const table = document.querySelector( tableSelector );
    if ( !table ) return false;

    const lines = [];
    for ( const row of table.querySelectorAll( 'tr' ) ) {
        const cells = Array.from( row.querySelectorAll( 'th, td' ) )
            .map( td => td.innerText.trim().replace( /\t/g, ' ' ) );
        lines.push( cells.join( '\t' ) );
    }

    try {
        await navigator.clipboard.writeText( lines.join( '\n' ) );
        return true;
    } catch {
        // Fallback for non-HTTPS or older browsers
        try {
            const ta = document.createElement( 'textarea' );
            ta.value = lines.join( '\n' );
            ta.style.cssText = 'position:fixed;left:-9999px;top:-9999px;opacity:0';
            document.body.appendChild( ta );
            ta.select();
            const ok = document.execCommand( 'copy' );
            document.body.removeChild( ta );
            return ok;
        } catch {
            return false;
        }
    }
}

// ─── Print ───────────────────────────────────────────────────

/**
 * Open the browser print dialog with only the clients table visible.
 * Adds a temporary print-only stylesheet.
 */
export function printTable() {
    const style = document.createElement( 'style' );
    style.id = 'print-only-style';
    style.textContent = `
        @media print {
            body > *:not(.card) { display: none !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd; }
            .btn, .pagination, .alert { display: none !important; }
        }
    `;
    document.head.appendChild( style );
    window.print();
    setTimeout( () => style.remove(), 1000 );
}

// ─── Aggregated composable ───────────────────────────────────

/**
 * Returns export helpers as an Alpine-compatible object.
 *
 * Usage:
 *   x-data="useExportData()"
 *   @click="csv(clientArray)"
 */
export function useExportData() {
    return {
        exporting: false,

        csv( clients, opts = {} ) {
            this.exporting = true;
            try {
                exportClientsCsv( clients, opts );
            } finally {
                this.exporting = false;
            }
        },

        async copy( selector = '.card-table' ) {
            const ok = await copyTableToClipboard( selector );
            return ok;
        },

        print() {
            printTable();
        },
    };
}
