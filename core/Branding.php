<?php
/** Company branding is contextual; developer attribution is independent. */
function branding_company_name(): string {
    static $names = [];
    if (!Auth::check()) return '';
    if (Auth::isGlobalAdmin()) return 'Управление платформой';
    $id = Auth::companyId();
    if (!$id) return '';
    if (!array_key_exists($id, $names)) {
        $row = DB::fetch('SELECT name FROM companies WHERE id=? AND is_active=1', [$id]);
        $names[$id] = (string)($row['name'] ?? '');
    }
    return $names[$id];
}
