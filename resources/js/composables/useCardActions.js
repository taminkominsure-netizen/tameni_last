/**
 * useCardActions — Admin card-review actions via API.
 *
 * Provides approve / reject / toggle-status helpers that call the
 * existing Laravel routes and return structured results.
 *
 * Routes consumed (from routes/web.php — prefix: /clients):
 *   POST  /clients/{client}/approve-card
 *   POST  /clients/{client}/reject-card
 *   POST  /clients/{client}/toggle-status
 *   POST  /clients/{client}/toggle-proceed
 *   POST  /clients/{client}/update-notes
 */

import { post } from './useHttp';

// ─── Actions ─────────────────────────────────────────────────

/**
 * Approve a client's card.
 * @param {number} clientId
 * @param {string} [adminNotes]
 * @returns {Promise<{ok:boolean, error?:string}>}
 */
export async function approveCard( clientId, adminNotes = '' ) {
    return post( `/clients/${ clientId }/approve-card`, {
        admin_notes: adminNotes,
    } );
}

/**
 * Reject a client's card.
 * @param {number} clientId
 * @param {string} reason    Required rejection reason
 * @param {string} [adminNotes]
 * @returns {Promise<{ok:boolean, error?:string}>}
 */
export async function rejectCard( clientId, reason, adminNotes = '' ) {
    return post( `/clients/${ clientId }/reject-card`, {
        rejection_reason: reason,
        admin_notes: adminNotes,
    } );
}

/**
 * Toggle active/inactive status of a client.
 * @param {number} clientId
 * @returns {Promise<{ok:boolean, error?:string}>}
 */
export async function toggleClientStatus( clientId ) {
    return post( `/clients/${ clientId }/toggle-status`, {} );
}

/**
 * Toggle whether the client can proceed to next steps.
 * @param {number} clientId
 * @returns {Promise<{ok:boolean, error?:string}>}
 */
export async function toggleCanProceed( clientId ) {
    return post( `/clients/${ clientId }/toggle-proceed`, {} );
}

/**
 * Update admin notes for a client.
 * @param {number} clientId
 * @param {string} notes
 * @returns {Promise<{ok:boolean, error?:string}>}
 */
export async function updateAdminNotes( clientId, notes ) {
    return post( `/clients/${ clientId }/update-notes`, {
        admin_notes: notes,
    } );
}

// ─── Aggregated composable ───────────────────────────────────

/**
 * Returns all card actions as a reactive Alpine-compatible object.
 *
 * Usage:
 *   x-data="useCardActions()"
 *   @click="approve(42)"
 */
export function useCardActions() {
    return {
        loading: false,
        lastError: null,

        /** Helper — wraps an action with loading / error state. */
        async _run( fn ) {
            this.loading = true;
            this.lastError = null;
            const result = await fn();
            this.loading = false;
            if ( !result.ok ) this.lastError = result.error?.message ?? 'Unknown error';
            return result;
        },

        async approve( clientId, notes = '' ) {
            return this._run( () => approveCard( clientId, notes ) );
        },

        async reject( clientId, reason, notes = '' ) {
            return this._run( () => rejectCard( clientId, reason, notes ) );
        },

        async toggleStatus( clientId ) {
            return this._run( () => toggleClientStatus( clientId ) );
        },

        async toggleProceed( clientId ) {
            return this._run( () => toggleCanProceed( clientId ) );
        },

        async saveNotes( clientId, notes ) {
            return this._run( () => updateAdminNotes( clientId, notes ) );
        },
    };
}
