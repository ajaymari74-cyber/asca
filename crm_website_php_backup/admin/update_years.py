import os
import re

files_to_update = [
    'activities.php', 'awards.php', 'chief_guests.php', 
    'placement_students.php', 'mentors.php', 'testimonials.php', 
    'master.php', 'intromedia.php', 'committees.php'
]

select_html = '''<select name="academic_year" class="form-select" required>
                        <?php 
                        $current_selected_year = htmlspecialchars(${VAR}['academic_year'] ?? '');
                        if (empty($current_selected_year)) {
                            $current_selected_year = date('Y') . '-' . (date('Y')+1);
                        }
                        for ($year = 2020; $year <= 2029; $year++) {
                            $next_year = $year + 1;
                            $academic_year_value = "$year-$next_year";
                            $selected = ($current_selected_year == $academic_year_value) ? 'selected' : '';
                            echo "<option value=\\"$academic_year_value\\" $selected>$academic_year_value</option>";
                        }
                        ?>
                    </select>'''

for f in files_to_update:
    path = os.path.join('c:\\projects\\ASTRA\\admin', f)
    if not os.path.exists(path): continue
    
    with open(path, 'r', encoding='utf-8') as file:
        content = file.read()
    
    # Check if academic_year input exists in the file at all
    if 'name="academic_year"' not in content:
        print(f"Could not find name='academic_year' in {f}")
        continue
        
    # Replace the input type="text" name="academic_year" with the select HTML
    # We need to find the specific variable name, e.g., $activity['academic_year']
    match = re.search(r'name="academic_year"\s+.*?value="<\?= htmlspecialchars\(\$(\w+)\[\'academic_year\'\]', content, re.DOTALL)
    
    if match:
        var_name = match.group(1)
        # Find the entire input block to replace
        pattern = re.compile(r'<input[^>]*name="academic_year"[^>]*>')
        new_select = select_html.replace('${VAR}', f"${var_name}")
        content_new = pattern.sub(new_select, content)
        
        if content != content_new:
            with open(path, 'w', encoding='utf-8') as file:
                file.write(content_new)
            print(f"Updated academic_year input in {f}")
    else:
        # Also match the ones with id="xxx" between name and value, or differing structures
        # A simpler replace: just find the input and replace
        # First find the variable for the module
        var_matches = re.search(r'\$(\w+)\[\'academic_year\'\]', content)
        if var_matches:
            var_name = var_matches.group(1)
            pattern = re.compile(r'<input[^>]*name="academic_year"[^>]*>')
            new_select = select_html.replace('${VAR}', f"${var_name}")
            content_new = pattern.sub(new_select, content)
            if content != content_new:
                with open(path, 'w', encoding='utf-8') as file:
                    file.write(content_new)
                print(f"Updated academic_year input in {f} using fallback regex")
        else:
            print(f"Could not find variable for academic_year in {f}")
