import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:marquee/marquee.dart';
import 'dart:async';
import 'dart:ui';
import 'package:flutter_vector_icons/flutter_vector_icons.dart';

// To use this code, you need the following packages.
// Add them to your pubspec.yaml file:
// dependencies:
//     flutter:
//       sdk: flutter
//     marquee: ^2.2.3
//     flutter_vector_icons: ^4.0.0
//     cupertino_icons: ^1.0.6

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  SystemChrome.setSystemUIOverlayStyle(const SystemUiOverlayStyle(
    statusBarColor: Colors.transparent,
    statusBarIconBrightness: Brightness.light,
    statusBarBrightness: Brightness.dark,
  ));
  runApp(const MyApp());
}

// -----------------------------------------------------------------------------
// --- 1. App's Root Widget & Theme (Enhanced Colors) ---------------------------
// -----------------------------------------------------------------------------
class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    // Defined a vibrant color palette based on trending styles
    const Color primaryBlue = Color(0xFF001F6E); // Deep, rich primary blue
    const Color secondaryAccent = Color(0xFFFF9900); // Vibrant orange
    const Color tertiaryBlue = Color(0xFF4A8AFF); // Lighter blue for highlights

    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Professional Showcase',
      theme: ThemeData(
        brightness: Brightness.light,
        useMaterial3: true,
        colorScheme: ColorScheme.fromSeed(
          seedColor: primaryBlue,
          primary: primaryBlue,
          secondary: secondaryAccent,
          tertiary: tertiaryBlue, // Added tertiary color
          brightness: Brightness.light,
          // Custom background for Neumorphic feel: a subtle light blue-grey
          surfaceContainerHighest: const Color(0xFFE3E9F2), 
        ),
        // Use a light, modern background
        scaffoldBackgroundColor: const Color(0xFFEBF2F7), 
      ),
      home: const AppShell(),
    );
  }
}

// -----------------------------------------------------------------------------
// --- 2. App Shell with Custom Bottom Navigation (Frosted Glass) --------------
// -----------------------------------------------------------------------------
class AppShell extends StatefulWidget {
  const AppShell({super.key});

  @override
  State<AppShell> createState() => _AppShellState();
}

class _AppShellState extends State<AppShell> {
  int _currentIndex = 0;
  late final PageController _pageController;

  @override
  void initState() {
    super.initState();
    _pageController = PageController();
  }

  @override
  void dispose() {
    _pageController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final List<Widget> pages = [
      const HomePage(),
      const PlaceholderPage(title: 'Committees', icon: Icons.groups_rounded),
      const PlaceholderPage(title: 'Activity', icon: Icons.local_activity_rounded),
      const PlaceholderPage(title: 'About Us', icon: Icons.info_rounded),
    ];

    return Scaffold(
      extendBody: true,
      body: PageView(
        controller: _pageController,
        physics: const NeverScrollableScrollPhysics(),
        children: pages,
        onPageChanged: (index) {
          setState(() => _currentIndex = index);
        },
      ),
      bottomNavigationBar: _CustomBottomNavBar(
        currentIndex: _currentIndex,
        onTap: (index) {
          HapticFeedback.heavyImpact();
          _pageController.jumpToPage(index);
        },
      ),
    );
  }
}

// --- Custom Bottom Navigation Bar with Frosted Glass Effect (Unchanged) ---
class _CustomBottomNavBar extends StatelessWidget {
  final int currentIndex;
  final Function(int) onTap;

  const _CustomBottomNavBar({required this.currentIndex, required this.onTap});

  @override
  Widget build(BuildContext context) {
    final colorScheme = Theme.of(context).colorScheme;
    final safeAreaBottom = MediaQuery.of(context).padding.bottom;

    return ClipRRect(
      borderRadius: const BorderRadius.only(
        topLeft: Radius.circular(30.0),
        topRight: Radius.circular(30.0),
      ),
      child: BackdropFilter(
        filter: ImageFilter.blur(sigmaX: 10, sigmaY: 10),
        child: Container(
          padding: EdgeInsets.fromLTRB(16, 12, 16, safeAreaBottom > 0 ? safeAreaBottom : 16),
          decoration: BoxDecoration(
            color: Colors.white.withOpacity(0.85),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withOpacity(0.15),
                blurRadius: 25,
                offset: const Offset(0, -8),
              )
            ],
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              _NavItem(
                icon: Feather.home, activeIcon: MaterialCommunityIcons.home_variant, label: 'Home',
                isActive: currentIndex == 0, color: colorScheme.primary, onTap: () => onTap(0),
              ),
              _NavItem(
                icon: Feather.users, activeIcon: MaterialCommunityIcons.account_group, label: 'Committees',
                isActive: currentIndex == 1, color: colorScheme.primary, onTap: () => onTap(1),
              ),
              _NavItem(
                icon: Feather.activity, activeIcon: MaterialCommunityIcons.chart_line, label: 'Activities',
                isActive: currentIndex == 2, color: colorScheme.primary, onTap: () => onTap(2),
              ),
              _NavItem(
                icon: Feather.info, activeIcon: MaterialCommunityIcons.information, label: 'About Us',
                isActive: currentIndex == 3, color: colorScheme.primary, onTap: () => onTap(3),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _NavItem extends StatelessWidget {
  final IconData icon, activeIcon;
  final String label;
  final bool isActive;
  final Color color;
  final VoidCallback onTap;

  const _NavItem({
    required this.icon, required this.activeIcon, required this.label,
    required this.isActive, required this.color, required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: GestureDetector(
        onTap: onTap,
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 400),
          curve: Curves.fastOutSlowIn,
          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 10),
          decoration: BoxDecoration(
            color: isActive ? color.withOpacity(0.15) : Colors.transparent,
            borderRadius: BorderRadius.circular(20),
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              IconTheme(
                data: IconThemeData(
                  size: 24,
                  color: isActive ? color : Theme.of(context).colorScheme.onSurface.withOpacity(0.6),
                ),
                child: AnimatedSwitcher(
                  duration: const Duration(milliseconds: 300),
                  transitionBuilder: (child, animation) => ScaleTransition(scale: animation, child: FadeTransition(opacity: animation, child: child)),
                  child: isActive ? Icon(activeIcon, key: const ValueKey('active')) : Icon(icon, key: const ValueKey('inactive')),
                ),
              ),
              const SizedBox(height: 4),
              Flexible(
                child: Text(
                  label,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    fontSize: 11,
                    fontWeight: isActive ? FontWeight.w800 : FontWeight.w500,
                    color: isActive ? color : Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// -----------------------------------------------------------------------------
// --- 3. Main HomePage --------------------------------------------------------
// -----------------------------------------------------------------------------
class HomePage extends StatelessWidget {
  const HomePage({super.key});

  @override
  Widget build(BuildContext context) {
    return const CustomScrollView(
      slivers: [
        // 1. Custom SliverAppBar with Greeting and Search Bar
        HomeSliverAppBar(),

        // 2. Announcements Bar
        SliverToBoxAdapter(child: AnnouncementBar()),

        // 3. Intro Slider
        SliverToBoxAdapter(child: IntroSlider()),

        // 4. Mission/Vision Segmented Nav
        SliverToBoxAdapter(child: ModernSegmentedNavBar()),

        // 5. Your Options (Quick Links) - NEUMORPHIC STYLE APPLIED HERE
        SliverToBoxAdapter(child: _BolderSectionHeader(title: "Your Options")),
        SliverToBoxAdapter(child: YourOptionsSection()),

        // 6. Recent Highlights Section (Chief Guest / Placements) - Luminous Cards
        SliverToBoxAdapter(child: _BolderSectionHeader(title: "Recent Highlights")),
        SliverToBoxAdapter(child: HighlightsSection()),

        // 7. Awards Card - NEUMORPHIC STYLE APPLIED HERE
        SliverToBoxAdapter(child: AwardsAchievementCard()),

        // 8. Our Partners
        SliverToBoxAdapter(child: _BolderSectionHeader(title: "Our Partners")),
        SliverToBoxAdapter(child: AcademicPartnersSection()),

        // 9. Alumni Testimonials
        SliverToBoxAdapter(child: _BolderSectionHeader(title: "Words From Our Alumni")),
        SliverToBoxAdapter(child: TestimonialsSection()),

        // Extra space for bottom nav
        SliverToBoxAdapter(child: SizedBox(height: 120)),
      ],
    );
  }
}

// -----------------------------------------------------------------------------
// --- 4. HIGHLIGHTS SECTION (Luminous Cards - UPDATED SIZE AND COLOR) ---------
// -----------------------------------------------------------------------------

// --- Highlights Section (UPDATED) ---
class HighlightsSection extends StatelessWidget {
  const HighlightsSection({super.key});

  @override
  Widget build(BuildContext context) {
    // Set a fixed height for visual balance
    return const Padding(
      padding: EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
      child: SizedBox(
        height: 220, // Uniform Height for both cards
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.stretch, // Stretch to use the fixed height
          children: [
            Expanded(child: ChiefGuestCard()),
            SizedBox(width: 16),
            Expanded(child: PlacementsCard()),
          ],
        ),
      ),
    );
  }
}

// --- UPDATED WIDGET: ChiefGuestCard with Modern Design ---
class ChiefGuestCard extends StatelessWidget {
  const ChiefGuestCard({super.key});

  @override
  Widget build(BuildContext context) {
    const Color primaryLuminous = Color(0xFF001F6E); // Deep primary blue (Uniform Base)
    const Color secondaryLuminous = Color(0xFF4A8AFF); // Luminous blue accent

    return Container(
      padding: const EdgeInsets.all(20.0), // Reduced padding for smaller size
      decoration: BoxDecoration(
        color: primaryLuminous, // Set the uniform dark color background
        borderRadius: BorderRadius.circular(28.0),
        boxShadow: [
          // Outer shadow for depth
          BoxShadow(
            color: Colors.black.withOpacity(0.4),
            blurRadius: 25,
            offset: const Offset(0, 10),
          ),
          // Inner blue glow/light source
          BoxShadow(
            color: secondaryLuminous.withOpacity(0.5),
            blurRadius: 30,
            spreadRadius: -10,
            offset: const Offset(0, -5), // Top glow effect
          ),
        ],
      ),
      child: Stack(
        alignment: Alignment.center,
        children: [
          // 1. Luminous backdrop for a soft glow
          Positioned.fill(
            child: ClipRRect(
              borderRadius: BorderRadius.circular(28.0),
              child: BackdropFilter(
                filter: ImageFilter.blur(sigmaX: 5, sigmaY: 5),
                child: Container(
                  decoration: BoxDecoration(
                    color: Colors.white.withOpacity(0.1), // Subtle frosted effect
                    borderRadius: BorderRadius.circular(28.0),
                    border: Border.all(color: Colors.white.withOpacity(0.2), width: 1.5),
                  ),
                ),
              ),
            ),
          ),
          Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Text(
                'CHIEF GUEST',
                style: TextStyle(
                  color: Colors.white,
                  fontSize: 16, // Slightly smaller text
                  fontWeight: FontWeight.w900,
                  letterSpacing: 2.0,
                  shadows: [Shadow(blurRadius: 5.0, color: Colors.black54)],
                ),
              ),
              const SizedBox(height: 15),
              // Icon with Metallic Glow (UPDATED ICON)
              Container(
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  gradient: LinearGradient(
                    colors: [secondaryLuminous, Colors.white.withOpacity(0.8)],
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                  ),
                  boxShadow: [
                    BoxShadow(blurRadius: 20.0, color: secondaryLuminous.withOpacity(0.8), spreadRadius: -5), // Strong glow
                  ],
                ),
                child: const Icon(
                  MaterialCommunityIcons.microphone_variant, //🎤 Requested microphone icon
                  color: Color(0xFF001F6E), // Dark primary color for icon body
                  size: 40, // Smaller icon size
                ),
              ),
              const SizedBox(height: 20),
              _ModernPillButton(
                text: 'View Details',
                onTap: () {
                  HapticFeedback.mediumImpact();
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
                    content: Text("Checking out the Chief Guest details... 🎤"),
                    behavior: SnackBarBehavior.floating,
                  ));
                },
                baseColor: secondaryLuminous,
                textColor: Colors.white,
              ),
            ],
          ),
        ],
      ),
    );
  }
}

// --- UPDATED WIDGET: PlacementsCard with Modern Design ---
class PlacementsCard extends StatelessWidget {
  const PlacementsCard({super.key});

  @override
  Widget build(BuildContext context) {
    const Color primaryLuminous = Color(0xFF001F6E); // Deep primary blue (Uniform Base)
    const Color secondaryLuminous = Color(0xFF66FF99); // Luminous green accent

    return Container(
      padding: const EdgeInsets.all(20.0), // Reduced padding for smaller size
      decoration: BoxDecoration(
        color: primaryLuminous, // Set the uniform dark color background
        borderRadius: BorderRadius.circular(28.0),
        boxShadow: [
          // Outer shadow for depth
          BoxShadow(
            color: Colors.black.withOpacity(0.4),
            blurRadius: 25,
            offset: const Offset(0, 10),
          ),
          // Inner green glow/light source
          BoxShadow(
            color: secondaryLuminous.withOpacity(0.5),
            blurRadius: 30,
            spreadRadius: -10,
            offset: const Offset(0, -5), // Top glow effect
          ),
        ],
      ),
      child: Stack(
        alignment: Alignment.center,
        children: [
          // 1. Luminous backdrop for a soft glow
          Positioned.fill(
            child: ClipRRect(
              borderRadius: BorderRadius.circular(28.0),
              child: BackdropFilter(
                filter: ImageFilter.blur(sigmaX: 5, sigmaY: 5),
                child: Container(
                  decoration: BoxDecoration(
                    color: Colors.white.withOpacity(0.1), // Subtle frosted effect
                    borderRadius: BorderRadius.circular(28.0),
                    border: Border.all(color: Colors.white.withOpacity(0.2), width: 1.5),
                  ),
                ),
              ),
            ),
          ),
          Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Text(
                'PLACEMENT',
                style: TextStyle(
                  color: Colors.white,
                  fontSize: 16, // Slightly smaller text
                  fontWeight: FontWeight.w900,
                  letterSpacing: 2.0,
                  shadows: [Shadow(blurRadius: 5.0, color: Colors.black54)],
                ),
              ),
              const SizedBox(height: 15),
              // Icon with Metallic Glow (Kept handshake)
              Container(
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  gradient: LinearGradient(
                    colors: [secondaryLuminous, Colors.white.withOpacity(0.8)],
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                  ),
                  boxShadow: [
                    BoxShadow(blurRadius: 20.0, color: secondaryLuminous.withOpacity(0.8), spreadRadius: -5), // Strong glow
                  ],
                ),
                child: const Icon(
                  MaterialCommunityIcons.handshake_outline,
                  color: Color(0xFF001F6E), // Dark primary color for icon body
                  size: 40, // Smaller icon size
                ),
              ),
              const SizedBox(height: 20),
              _ModernPillButton(
                text: 'View Record',
                onTap: () {
                  HapticFeedback.mediumImpact();
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
                    content: Text("Viewing the latest placement statistics... 💼"),
                    behavior: SnackBarBehavior.floating,
                  ));
                },
                baseColor: secondaryLuminous,
                textColor: Colors.black87,
              ),
            ],
          ),
        ],
      ),
    );
  }
}

// --- NEW/UPDATED BUTTON STYLE for Modern Cards (Unchanged) ---
class _ModernPillButton extends StatelessWidget {
  final String text;
  final VoidCallback onTap;
  final Color baseColor;
  final Color textColor;

  const _ModernPillButton({
    required this.text,
    required this.onTap,
    required this.baseColor,
    required this.textColor,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: baseColor.withOpacity(0.2), // Light background to mimic recess
        borderRadius: BorderRadius.circular(25),
        boxShadow: [
          BoxShadow(
            color: baseColor.withOpacity(0.5),
            blurRadius: 15,
            offset: const Offset(0, 5),
          ),
          BoxShadow(
            color: Colors.black.withOpacity(0.1),
            blurRadius: 10,
            offset: const Offset(0, -5),
          ),
        ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onTap,
          borderRadius: BorderRadius.circular(25),
          child: Container(
            padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 16), // Adjusted padding
            decoration: BoxDecoration(
              color: baseColor.withOpacity(0.9),
              borderRadius: BorderRadius.circular(25),
              border: Border.all(color: Colors.white.withOpacity(0.6), width: 1), // Light border
            ),
            child: Text(
              text,
              textAlign: TextAlign.center,
              style: TextStyle(
                color: textColor,
                fontSize: 14,
                fontWeight: FontWeight.w900,
                letterSpacing: 0.5,
              ),
            ),
          ),
        ),
      ),
    );
  }
}

// -----------------------------------------------------------------------------
// --- 5. SILVER APP BAR & SEARCH BAR (Refined Gradient) -----------------------
// -----------------------------------------------------------------------------

// --- Custom Sliver App Bar with Gradient and Search (Unchanged) ---
class HomeSliverAppBar extends StatelessWidget {
  const HomeSliverAppBar({super.key});

  @override
  Widget build(BuildContext context) {
    final colorScheme = Theme.of(context).colorScheme;

    return SliverAppBar(
      backgroundColor: Theme.of(context).scaffoldBackgroundColor,
      surfaceTintColor: Colors.transparent,
      pinned: true,
      floating: true,
      snap: true,
      expandedHeight: 180.0,
      flexibleSpace: FlexibleSpaceBar(
        centerTitle: false,
        titlePadding: EdgeInsets.zero,
        background: HomeHeader(colorScheme: colorScheme),
      ),
      bottom: PreferredSize(
        preferredSize: const Size.fromHeight(70.0),
        child: Padding(
          padding: const EdgeInsets.only(bottom: 16.0, left: 16.0, right: 16.0),
          // Wrap the search bar in a Row with Expanded to prevent overflow errors
          child: Row(
            children: [
              Expanded(child: ModernSearchBar(colorScheme: colorScheme)),
            ],
          ),
        ),
      ),
    );
  }
}

class HomeHeader extends StatelessWidget {
  final ColorScheme colorScheme;
  const HomeHeader({required this.colorScheme, super.key});

  @override
  Widget build(BuildContext context) {
    final topPadding = MediaQuery.of(context).padding.top;
    const Color darkBlue = Color(0xFF000077);

    return Container(
      padding: EdgeInsets.fromLTRB(20, topPadding + 16, 20, 16),
      decoration: BoxDecoration(
        // Bolder Gradient for a premium look
        gradient: LinearGradient(
          colors: [colorScheme.primary, darkBlue],
          begin: Alignment.topCenter,
          end: Alignment.bottomCenter,
        ),
        borderRadius: const BorderRadius.only(
          bottomLeft: Radius.circular(30),
          bottomRight: Radius.circular(30),
        ),
        boxShadow: [
          BoxShadow(
            color: darkBlue.withOpacity(0.5),
            blurRadius: 15,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Expanded(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: const [
                Text(
                  "Welcome Back! 👋",
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 18,
                    fontWeight: FontWeight.w500,
                  ),
                ),
                SizedBox(height: 4),
                Text(
                  "Professional Showcase",
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 24,
                    fontWeight: FontWeight.w900, // Very bold
                  ),
                ),
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.all(2),
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              border: Border.all(color: Colors.white, width: 2.5),
            ),
            child: CircleAvatar(
              radius: 24,
              backgroundColor: colorScheme.secondaryContainer,
              child: Icon(Icons.person, color: colorScheme.primary, size: 28),
            ),
          ),
        ],
      ),
    );
  }
}

class ModernSearchBar extends StatefulWidget {
  final ColorScheme colorScheme;
  const ModernSearchBar({required this.colorScheme, super.key});

  @override
  State<ModernSearchBar> createState() => _ModernSearchBarState();
}

class _ModernSearchBarState extends State<ModernSearchBar> {
  final TextEditingController _controller = TextEditingController();
  final FocusNode _focusNode = FocusNode();
  bool _isSearching = false;

  @override
  void initState() {
    super.initState();
    _focusNode.addListener(() => setState(() => _isSearching = _focusNode.hasFocus));
    _controller.addListener(() => setState(() {})); // Listener for suffix icon visibility
  }

  @override
  void dispose() {
    _controller.dispose();
    _focusNode.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final colorScheme = widget.colorScheme;
    return AnimatedContainer(
      duration: const Duration(milliseconds: 300),
      curve: Curves.easeInOut,
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16.0),
        border: Border.all(
          color: _isSearching ? colorScheme.primary : Colors.grey.shade300,
          width: 2.0, // Thicker border on focus
        ),
        boxShadow: [
          if (_isSearching)
            BoxShadow(
              color: colorScheme.primary.withOpacity(0.2),
              blurRadius: 12,
              offset: const Offset(0, 6),
            ),
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: TextField(
        controller: _controller,
        focusNode: _focusNode,
        style: TextStyle(color: colorScheme.onSurface, fontSize: 16, fontWeight: FontWeight.w500),
        cursorColor: colorScheme.primary,
        decoration: InputDecoration(
          hintText: "Search for events, faculty, or news...",
          hintStyle: TextStyle(color: colorScheme.onSurface.withOpacity(0.6)),
          prefixIcon: Icon(Icons.search_rounded, color: colorScheme.primary, size: 24),
          suffixIcon: _controller.text.isNotEmpty
              ? IconButton(
                  icon: Icon(Icons.clear_rounded, color: colorScheme.secondary, size: 20),
                  onPressed: () => setState(() => _controller.clear()),
                )
              : null,
          border: InputBorder.none,
          contentPadding: const EdgeInsets.symmetric(vertical: 16),
        ),
      ),
    );
  }
}

// -----------------------------------------------------------------------------
// --- 6. NEUMORPHIC STYLE WIDGETS (YourOptionsSection & AwardsCard) -----------
// -----------------------------------------------------------------------------

class YourOptionsSection extends StatelessWidget {
  const YourOptionsSection({super.key});

  // Updated to use a Neumorphic/Soft UI style container
  Widget _buildOptionItem(BuildContext context, {required IconData icon, required String label, required Color color}) {
    final baseColor = Theme.of(context).scaffoldBackgroundColor;
    return Expanded(
      child: GestureDetector(
        onTap: () {
          HapticFeedback.mediumImpact();
          ScaffoldMessenger.of(context).showSnackBar(SnackBar(
            content: Text("$label tapped!"),
            backgroundColor: Theme.of(context).colorScheme.primaryContainer,
            behavior: SnackBarBehavior.floating,
          ));
        },
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              width: 65, height: 65, // Slightly larger
              decoration: BoxDecoration(
                color: baseColor,
                borderRadius: BorderRadius.circular(20),
                boxShadow: [
                  // Convex Neumorphic Shadow (Top-Left Light, Bottom-Right Dark)
                  BoxShadow(color: Colors.white.withOpacity(0.9), offset: const Offset(-4, -4), blurRadius: 12),
                  BoxShadow(color: Colors.black.withOpacity(0.12), offset: const Offset(4, 4), blurRadius: 12),
                ],
                border: Border.all(color: Colors.white.withOpacity(0.5), width: 0.5),
              ),
              child: Center(child: Icon(icon, color: color, size: 30)),
            ),
            const SizedBox(height: 8),
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 2.0),
              child: Text(
                label,
                textAlign: TextAlign.center,
                maxLines: 1, 
                overflow: TextOverflow.ellipsis, 
                style: TextStyle(
                  fontWeight: FontWeight.w700,
                  color: Theme.of(context).colorScheme.onSurface.withOpacity(0.9),
                  fontSize: 12
                )
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final colorScheme = Theme.of(context).colorScheme;
    final baseColor = Theme.of(context).scaffoldBackgroundColor;
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 8, 16, 8),
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 20.0, horizontal: 8.0),
        decoration: BoxDecoration(
          color: baseColor, // Use scaffold background color for blending
          borderRadius: BorderRadius.circular(28.0),
          // Subtle, unified shadow for the main container
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.08),
              blurRadius: 15,
              offset: const Offset(0, 6),
            ),
          ],
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceEvenly,
          children: [
            _buildOptionItem(context, icon: Ionicons.image_sharp, label: 'Gallery', color: colorScheme.primary),
            _buildOptionItem(context, icon: Ionicons.logo_twitter, label: 'Social', color: colorScheme.secondary), 
            _buildOptionItem(context, icon: Ionicons.globe_sharp, label: 'Visit Web', color: Colors.green.shade700),
            _buildOptionItem(context, icon: Ionicons.book_sharp, label: 'Library', color: Colors.purple),
            _buildOptionItem(context, icon: Ionicons.call_sharp, label: 'Contact', color: Colors.redAccent),
          ],
        ),
      ),
    );
  }
}

class AwardsAchievementCard extends StatelessWidget {
  const AwardsAchievementCard({super.key});
  @override
  Widget build(BuildContext context) {
    final baseColor = Theme.of(context).scaffoldBackgroundColor;
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 24, 16, 8),
      child: InkWell(
        borderRadius: BorderRadius.circular(28.0),
        onTap: () {
          HapticFeedback.mediumImpact();
          ScaffoldMessenger.of(context).showSnackBar(SnackBar(
            content: const Text("Navigating to all achievements... 🏆"),
            backgroundColor: Theme.of(context).colorScheme.primaryContainer,
            behavior: SnackBarBehavior.floating,
          ));
        },
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 24.0, vertical: 26.0), // More vertical padding
          decoration: BoxDecoration(
            color: baseColor, // Use scaffold background color
            borderRadius: BorderRadius.circular(28.0),
            boxShadow: [
              // Enhanced Neumorphic Shadow for this card
              BoxShadow(color: Colors.white.withOpacity(0.9), offset: const Offset(-8, -8), blurRadius: 20),
              BoxShadow(color: Colors.black.withOpacity(0.12), offset: const Offset(8, 8), blurRadius: 20),
            ],
            border: Border.all(color: Colors.white.withOpacity(0.5), width: 0.5),
          ),
          child: Row(
            children: [
              Icon(Icons.emoji_events_rounded, color: Theme.of(context).colorScheme.tertiary, size: 32),
              const SizedBox(width: 16),
              Expanded(
                child: Text("Awards & Achievements", style: TextStyle(fontWeight: FontWeight.w800, color: Theme.of(context).colorScheme.onSurface, fontSize: 18)),
              ),
              Icon(Icons.arrow_forward_ios_rounded, color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7), size: 16),
            ],
          ),
        ),
      ),
    );
  }
}

// -----------------------------------------------------------------------------
// --- 7. INTRO SLIDER (Custom ClipPath & Parallax) ----------------------------
// -----------------------------------------------------------------------------

class IntroSlider extends StatefulWidget {
  const IntroSlider({super.key});
  @override
  State<IntroSlider> createState() => _IntroSliderState();
}

class _IntroSliderState extends State<IntroSlider> {
  final PageController _pageController = PageController();
  int _currentPage = 0;
  Timer? _timer;
  final List<Map<String, String>> _sliderData = [
    {"image": "https://images.unsplash.com/photo-1541888946660-900378038758?w=800&q=80", "title": "Cutting-Edge Research", "subtitle": "Explore our latest innovations and projects."},
    {"image": "https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80", "title": "Career Opportunities", "subtitle": "Shape your future with our placement cell."},
    {"image": "https://images.unsplash.com/photo-1541708842602-8f1350a2472e?w=800&q=80", "title": "Vibrant Campus Life", "subtitle": "A blend of academics and extracurriculars."}
  ];

  @override
  void initState() {
    super.initState();
    _pageController.addListener(() {
      setState(() {
        // Force rebuild on scroll to enable parallax effect
      });
    });

    _timer = Timer.periodic(const Duration(seconds: 4), (timer) {
      if (!mounted) {
        timer.cancel();
        return;
      }
      _currentPage = (_currentPage + 1) % _sliderData.length;
      if (_pageController.hasClients) {
        _pageController.animateToPage(_currentPage, duration: const Duration(milliseconds: 500), curve: Curves.easeInOut);
      }
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    _pageController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: AspectRatio(
        aspectRatio: 16 / 9,
        child: Stack(
          alignment: Alignment.bottomCenter,
          children: [
            ClipPath( // Apply a unique clipping path for a modern edge
              clipper: _CustomSliderClipper(),
              child: PageView.builder(
                controller: _pageController,
                itemCount: _sliderData.length,
                onPageChanged: (index) => setState(() => _currentPage = index),
                itemBuilder: (context, index) {
                  final item = _sliderData[index];
                  return _buildSliderItem(context, item['image']!, item['title']!, item['subtitle']!, index);
                },
              ),
            ),
            Positioned(
              bottom: 16.0,
              child: Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: List.generate(_sliderData.length, (index) => _buildDotIndicator(index == _currentPage, context)),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSliderItem(BuildContext context, String imageUrl, String title, String subtitle, int index) {
    // Parallax calculation
    double value = 0.0;
    if (_pageController.position.haveDimensions) {
      value = index - _pageController.page!;
      value = (value * 0.5).clamp(-1.0, 1.0); // Clamping the value for subtle movement
    }

    return GestureDetector(
      onTap: () {
        HapticFeedback.lightImpact();
      },
      child: Container(
        margin: const EdgeInsets.symmetric(horizontal: 16.0),
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(28.0), // Consistent large radius
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.2),
              blurRadius: 20,
              offset: const Offset(0, 10),
            ),
          ],
        ),
        child: ClipRRect(
          borderRadius: BorderRadius.circular(28.0),
          child: Stack(
            children: [
              // Parallax Image
              Positioned.fill(
                left: value * 30, // Subtle horizontal shift
                right: value * -30,
                child: Image.network(imageUrl, fit: BoxFit.cover, 
                  errorBuilder: (context, error, stackTrace) => Container(color: Theme.of(context).colorScheme.primaryContainer),
                ),
              ),
              // Gradient Overlay
              Container(
                decoration: BoxDecoration(
                  gradient: LinearGradient(
                    colors: [Colors.black.withOpacity(0.85), Colors.transparent], // Darker overlay
                    begin: Alignment.bottomCenter,
                    end: Alignment.center,
                  ),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(24.0),
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.end,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Added FittedBox to prevent text overflow
                      FittedBox(
                        fit: BoxFit.scaleDown,
                        child: Text(title, maxLines: 1, style: const TextStyle(color: Colors.white, fontSize: 26, fontWeight: FontWeight.w900, shadows: [Shadow(blurRadius: 4.0, color: Colors.black)])),
                      ),
                      const SizedBox(height: 6),
                      // Added Flexible to prevent text overflow
                      Flexible(child: Text(subtitle, maxLines: 2, overflow: TextOverflow.ellipsis, style: const TextStyle(color: Colors.white70, fontSize: 17, shadows: [Shadow(blurRadius: 4.0, color: Colors.black)]))),
                      const SizedBox(height: 12),
                      ElevatedButton(
                        onPressed: () {
                          HapticFeedback.lightImpact();
                        },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Theme.of(context).colorScheme.secondary,
                          foregroundColor: Theme.of(context).colorScheme.onSecondary,
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
                          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                          elevation: 5,
                        ),
                        child: const Text('Discover', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 15)),
                      )
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildDotIndicator(bool isActive, BuildContext context) {
    return AnimatedContainer(
      duration: const Duration(milliseconds: 300),
      margin: const EdgeInsets.symmetric(horizontal: 4.0),
      height: 10.0, // Thicker dot
      width: isActive ? 28.0 : 10.0, // Longer active indicator
      decoration: BoxDecoration(
        color: isActive ? Theme.of(context).colorScheme.secondary : Colors.white70,
        borderRadius: BorderRadius.circular(12),
      ),
    );
  }
}

// Custom Clipper for the unique slider shape
class _CustomSliderClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    final path = Path();
    // Start at top-left
    path.lineTo(0, size.height);
    
    // Create a slight inward curve at the bottom
    path.quadraticBezierTo(size.width * 0.05, size.height * 0.95, size.width * 0.5, size.height);
    path.quadraticBezierTo(size.width * 0.95, size.height * 0.95, size.width, size.height);
    
    path.lineTo(size.width, 0); // Line to top-right
    path.close();
    return path;
  }

  @override
  bool shouldReclip(CustomClipper<Path> oldClipper) => false;
}


// -----------------------------------------------------------------------------
// --- 8. REMAINING WIDGETS (Slight style refinements) -------------------------
// -----------------------------------------------------------------------------

// --- Helper widget for section titles (BOLDER) (Unchanged) ---
class _BolderSectionHeader extends StatelessWidget {
  final String title;
  const _BolderSectionHeader({required this.title});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 32, 20, 10), // Increased top spacing
      child: Text(
        title,
        style: TextStyle(
            fontSize: 26, // Even Bolder size
            fontWeight: FontWeight.w900,
            color: Theme.of(context).colorScheme.onSurface),
      ),
    );
  }
}

// --- Placeholder Page (Unchanged) ---
class PlaceholderPage extends StatelessWidget {
  final String title;
  final IconData icon;
  const PlaceholderPage({super.key, required this.title, required this.icon});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(title, style: TextStyle(fontWeight: FontWeight.w800, color: Theme.of(context).colorScheme.onSurface)),
        backgroundColor: Colors.white,
        elevation: 2,
        surfaceTintColor: Colors.white,
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(icon, size: 80, color: Theme.of(context).colorScheme.primary.withOpacity(0.5)),
            const SizedBox(height: 20),
            Text(
              "Content for '$title' coming soon! 🛠️",
              style: Theme.of(context).textTheme.headlineSmall?.copyWith(
                    color: Theme.of(context).colorScheme.onSurface.withOpacity(0.5),
                  ),
            ),
          ],
        ),
      ),
    );
  }
}

// --- Testimonials Section (Unchanged, already highly functional and styled) ---

class Testimonial {
  final String text;
  final String author;
  final String role;
  final String companyLogoUrl;
  final String authorImageUrl;

  Testimonial({
    required this.text,
    required this.author,
    required this.role,
    required this.companyLogoUrl,
    required this.authorImageUrl,
  });
}

class TestimonialsSection extends StatefulWidget {
  const TestimonialsSection({super.key});
  @override
  State<TestimonialsSection> createState() => _TestimonialsSectionState();
}

class _TestimonialsSectionState extends State<TestimonialsSection> with SingleTickerProviderStateMixin {
  int _selectedIndex = 0;
  late AnimationController _animationController;
  late Animation<Offset> _slideAnimation;
  late Animation<double> _fadeAnimation;

  final List<Testimonial> _testimonials = [
    Testimonial(
        text: "With the structured curriculum, I could learn programming in a short period with thorough practice and crack my internship.",
        author: "Sk Izajur Rahaman", role: "Research (Intern) @ Adobe",
        companyLogoUrl: "https://i.ibb.co/bW2z2yM/adobe.png",
        authorImageUrl: "https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?w=200"),
    Testimonial(
        text: "The hands-on projects and mentorship were invaluable. It's the perfect launchpad for a career in tech.",
        author: "Priya Sharma", role: "Software Engineer @ Zoho",
        companyLogoUrl: "https://i.ibb.co/PgpbfvM/zoho.png",
        authorImageUrl: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200"),
    Testimonial(
        text: "A truly transformative experience that prepared me for the real-world challenges of the industry.",
        author: "Rahul Verma", role: "Data Scientist @ Infosys",
        companyLogoUrl: "https://i.ibb.co/b3XzqYn/infosys.png",
        authorImageUrl: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200"),
  ];

  @override
  void initState() {
    super.initState();
    _animationController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 600), // Slightly longer duration for smoother animation
    );
    _slideAnimation = Tween<Offset>(begin: const Offset(1.0, 0.0), end: Offset.zero).animate(CurvedAnimation(
      parent: _animationController,
      curve: Curves.easeOutCubic, // More dynamic curve
    ));
    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(CurvedAnimation(
      parent: _animationController,
      curve: Curves.easeIn,
    ));
    // Initial content animation
    _animationController.forward();
  }

  // FIXED: Now correctly triggers the content animation and state change
  void _changeTestimonial(int newIndex) {
    if (newIndex == _selectedIndex) return;
    _animationController.reverse().then((_) {
      setState(() {
        _selectedIndex = newIndex;
      });
      // Start forward animation immediately after state change
      _animationController.forward(from: 0.0);
    });
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final currentTestimonial = _testimonials[_selectedIndex];

    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 8, 16, 8),
      child: Container(
        padding: const EdgeInsets.all(30.0), // More padding
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(28.0), // Larger, modern radius
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.12),
              blurRadius: 20, // Stronger shadow
              offset: const Offset(0, 8),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.center,
          children: [
            const QuoteIcon(),
            const SizedBox(height: 24),
            // Animated content using SlideTransition and FadeTransition
            AnimatedBuilder(
              animation: _animationController,
              builder: (context, child) {
                return SlideTransition(
                  position: _slideAnimation,
                  child: FadeTransition(
                    opacity: _fadeAnimation,
                    child: Column(
                      key: ValueKey(_selectedIndex), // Key changes force rebuild/animation for new content
                      children: [
                        Text(
                          currentTestimonial.text,
                          textAlign: TextAlign.center,
                          style: TextStyle(fontSize: 19, fontStyle: FontStyle.italic, fontWeight: FontWeight.w600, height: 1.6, color: Theme.of(context).colorScheme.onSurface),
                        ),
                        const SizedBox(height: 30),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            CircleAvatar(
                              radius: 28, // Slightly larger avatar
                              backgroundImage: NetworkImage(currentTestimonial.authorImageUrl),
                              backgroundColor: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                              onBackgroundImageError: (exception, stackTrace) => const Icon(Icons.person, color: Colors.grey),
                            ),
                            const SizedBox(width: 15),
                            Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(currentTestimonial.author, style: TextStyle(fontWeight: FontWeight.w800, fontSize: 18, color: Theme.of(context).colorScheme.primary)),
                                Row(
                                  children: [
                                    // Company Logo
                                    SizedBox(
                                      height: 20, // Adjust height as needed
                                      child: Image.network(
                                        currentTestimonial.companyLogoUrl,
                                        fit: BoxFit.contain,
                                        errorBuilder: (context, error, stackTrace) => Icon(Icons.business, size: 18, color: Theme.of(context).colorScheme.onSurface.withOpacity(0.6)),
                                      ),
                                    ),
                                    const SizedBox(width: 8),
                                    Text(currentTestimonial.role, style: TextStyle(color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7), fontSize: 14)),
                                  ],
                                ),
                              ],
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
            const SizedBox(height: 24),
            // Profile Image Switcher
            Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: List.generate(_testimonials.length, (index) {
                return GestureDetector(
                  onTap: () {
                    // This now calls the fixed method
                    _changeTestimonial(index);
                  },
                  child: Container(
                    margin: const EdgeInsets.symmetric(horizontal: 8),
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      border: Border.all(
                        color: _selectedIndex == index ? Theme.of(context).colorScheme.primary : Colors.transparent,
                        width: 4.0, // Thicker border for selection
                      ),
                      boxShadow: [
                        if (_selectedIndex == index)
                          BoxShadow(
                            color: Theme.of(context).colorScheme.primary.withOpacity(0.4),
                            blurRadius: 10,
                          ),
                      ],
                    ),
                    child: ClipOval(
                      child: Opacity(
                        opacity: _selectedIndex == index ? 1.0 : 0.6,
                        child: Image.network(
                          _testimonials[index].authorImageUrl,
                          width: 48, // Size of the profile image
                          height: 48,
                          fit: BoxFit.cover,
                          errorBuilder: (context, error, stackTrace) => Icon(Icons.person_pin, size: 48, color: Colors.grey.shade400),
                        ),
                      ),
                    ),
                  ),
                );
              }),
            ),
          ],
        ),
      ),
    );
  }
}

class QuoteIcon extends StatelessWidget {
  const QuoteIcon({super.key});
  @override
  Widget build(BuildContext context) {
    return CustomPaint(
      size: const Size(40, 30),
      painter: _QuotePainter(color: Theme.of(context).colorScheme.primary.withOpacity(0.35)),
    );
  }
}

class _QuotePainter extends CustomPainter {
  final Color color;
  _QuotePainter({required this.color});

  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()..color = color..style = PaintingStyle.fill;
    final path = Path()
      ..moveTo(0, size.height)..cubicTo(0, size.height * 0.4, size.width * 0.2, 0, size.width * 0.5, 0)
      ..cubicTo(size.width * 0.4, 0, size.width * 0.3, size.height * 0.3, size.width * 0.3, size.height)..close()
      ..moveTo(size.width * 0.7, size.height)..cubicTo(size.width * 0.7, size.height * 0.4, size.width * 0.9, 0, size.width, 0)
      ..cubicTo(size.width * 0.9, 0, size.width * 0.8, size.height * 0.3, size.width * 0.8, size.height)..close();
    canvas.drawPath(path, paint);
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}

// --- Academic Partners Section (Refined scrolling logic and color) ---
class AcademicPartnersSection extends StatefulWidget {
  const AcademicPartnersSection({super.key});
  @override
  State<AcademicPartnersSection> createState() => _AcademicPartnersSectionState();
}

class _AcademicPartnersSectionState extends State<AcademicPartnersSection> {
  late final ScrollController _scrollController;
  static const List<String> _logoUrls = [
    'https://i.ibb.co/L8pM4m9/naanmudhalvan.png','https://i.ibb.co/P9g4Tvy/oracle.png',
    'https://i.ibb.co/b3XzqYn/infosys.png','https://i.ibb.co/PgpbfvM/zoho.png',
  ];
  final List<String> _scrollingLogos = [..._logoUrls, ..._logoUrls, ..._logoUrls];
  Timer? _scrollTimer;

  @override
  void initState() {
    super.initState();
    _scrollController = ScrollController();
    // Schedule the scrolling to start after the frame is built
    WidgetsBinding.instance.addPostFrameCallback((_) => _startScrolling());
  }

  void _startScrolling() {
    if (!mounted) return; // Ensure widget is still mounted
    // Calculate one block width (150 width + 2*25 margin) * number of logos
    final double oneBlockWidth = _logoUrls.length * 200.0; 

    // Jump to the start of the second set to create an infinite loop effect
    _scrollController.jumpTo(oneBlockWidth);

    // Start animating
    _scrollTimer = Timer.periodic(const Duration(milliseconds: 50), (timer) {
      if (!mounted) {
        timer.cancel();
        return;
      }
      // Check if we can scroll
      if (!_scrollController.hasClients || _scrollController.position.maxScrollExtent == 0) return;

      double currentPosition = _scrollController.position.pixels;
      double targetPosition = currentPosition + 1.2; // Smooth scroll speed

      if (targetPosition >= oneBlockWidth * 2) { // If it reaches the end of the second block
        _scrollController.jumpTo(oneBlockWidth); // Jump back to the start of the first block
      } else {
        // Use animateTo for smoother (though less efficient) scrolling, but jumpTo works well for a fixed scroll speed
        _scrollController.jumpTo(targetPosition);
      }
    });
  }

  @override
  void dispose() {
    _scrollController.dispose();
    _scrollTimer?.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    // Brighter logo color for better contrast on white background
    Color logoColor = Colors.black.withOpacity(0.85); 

    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 8, 16, 8),
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 30.0), // More padding
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(28.0),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.12),
              blurRadius: 20,
              offset: const Offset(0, 8),
            ),
          ],
        ),
        child: Column(
          children: [
            Text('Our Academic & Industrial Partners', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: Theme.of(context).colorScheme.onSurface)),
            const SizedBox(height: 30),
            SizedBox(
              height: 60, // Taller space for logos
              child: ListView.builder(
                controller: _scrollController,
                physics: const NeverScrollableScrollPhysics(),
                scrollDirection: Axis.horizontal,
                itemCount: _scrollingLogos.length,
                itemBuilder: (context, index) {
                  return Container(
                    width: 150,
                    margin: const EdgeInsets.symmetric(horizontal: 25), // More margin
                    child: Image.network(
                      _scrollingLogos[index], fit: BoxFit.contain, color: logoColor,
                      errorBuilder: (context, error, stackTrace) => Icon(Icons.business_rounded, color: logoColor, size: 45),
                    ),
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// --- Modern Segmented Nav Bar (Unchanged, already great design) ---

class ModernSegmentedNavBar extends StatefulWidget {
  const ModernSegmentedNavBar({super.key});
  @override
  State<ModernSegmentedNavBar> createState() => _ModernSegmentedNavBarState();
}

class _ModernSegmentedNavBarState extends State<ModernSegmentedNavBar> {
  int _selectedIndex = 2; // Set 'Our Mission' as default selected
  
  final List<String> _options = ['History', 'Our Vision', 'Our Mission'];
  final List<IconData> _icons = [
    MaterialCommunityIcons.history,
    MaterialCommunityIcons.eye_check,
    MaterialCommunityIcons.flag_variant
  ];
  
  final List<Color> _segmentColors = [const Color(0xFFC70039), const Color(0xFF001F6E), const Color(0xFF4CAF50)]; // Updated to deep blue
  final List<String> _contentTitles = ['A Legacy of Innovation', 'Envisioning Tomorrow', 'Our Commitment'];
  final List<String> _contentBodies = [
    'Founded in 2010, we began as a small startup with a big dream, marked by relentless innovation and a commitment to pushing boundaries. Today, we are a global leader in our industry.',
    'Our vision is to create technology that empowers humanity. We aim to build a future that is more connected, sustainable, and equitable for all, striving to be the most trusted brand in tech.',
    'To deliver exceptional value through pioneering products and unparalleled service. We are committed to fostering a culture of growth and operating with absolute integrity.'
  ];

  void _showContentPopup(BuildContext context, int index) {
    showDialog(
      context: context,
      barrierColor: Colors.black.withOpacity(0.6),
      builder: (BuildContext context) => Dialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(30)),
        backgroundColor: Colors.white,
        child: Padding(
          padding: const EdgeInsets.all(35.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Icon(_icons[index], color: _segmentColors[index], size: 30),
                  const SizedBox(width: 12),
                  Expanded(child: Text(_contentTitles[index], style: TextStyle(fontSize: 24, fontWeight: FontWeight.w900, color: _segmentColors[index]))),
                ],
              ),
              const SizedBox(height: 20),
              Text(_contentBodies[index], style: TextStyle(fontSize: 17, height: 1.6, color: Theme.of(context).colorScheme.onSurface.withOpacity(0.85))),
              const SizedBox(height: 30),
              Center(
                child: ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _segmentColors[index],
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
                    padding: const EdgeInsets.symmetric(horizontal: 40, vertical: 15),
                    elevation: 8,
                  ),
                  onPressed: () {
                    HapticFeedback.lightImpact();
                    Navigator.of(context).pop();
                  },
                  child: const Text('Got It! 👍', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 16)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 12.0),
      child: Container(
        padding: const EdgeInsets.all(8.0),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(50.0),
            boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.12),
              blurRadius: 20,
              offset: const Offset(0, 8),
            ),
          ],
        ),
        child: Row(
          children: List.generate(_options.length, (index) {
            final isSelected = _selectedIndex == index;
            return Expanded(
              child: GestureDetector(
                onTap: () {
                  HapticFeedback.mediumImpact();
                  setState(() => _selectedIndex = index);
                  _showContentPopup(context, index);
                },
                child: AnimatedContainer(
                  duration: const Duration(milliseconds: 300),
                  curve: Curves.easeInOut,
                  padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 10),
                  decoration: BoxDecoration(
                    color: isSelected ? _segmentColors[index] : Colors.transparent, // Active pill background
                    borderRadius: BorderRadius.circular(50.0),
                  ),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(_icons[index], color: isSelected ? Colors.white : Theme.of(context).colorScheme.onSurface.withOpacity(0.6), size: 20),
                      const SizedBox(width: 8),
                      Flexible(
                        child: Text(
                          _options[index],
                          style: TextStyle(fontWeight: FontWeight.w800, fontSize: 14, color: isSelected ? Colors.white : Theme.of(context).colorScheme.onSurface.withOpacity(0.7)),
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            );
          }),
        ),
      ),
    );
  }
}

// --- Announcement Bar (Unchanged, already highly effective) ---
class AnnouncementBar extends StatelessWidget {
  const AnnouncementBar({super.key});
  @override
  Widget build(BuildContext context) {
    final colorScheme = Theme.of(context).colorScheme;
    return Material(
      color: colorScheme.surfaceContainerHighest,
      child: InkWell(
        onTap: () {
          HapticFeedback.lightImpact();
          ScaffoldMessenger.of(context).showSnackBar(SnackBar(
            content: Text("Banner tapped! View all announcements.", style: TextStyle(color: colorScheme.onPrimaryContainer)),
            backgroundColor: colorScheme.primaryContainer,
            behavior: SnackBarBehavior.floating,
          ));
        },
        child: Container(
          height: 60, // Slightly taller for better spacing
          padding: const EdgeInsets.symmetric(horizontal: 16),
          child: Row(
            children: [
              Icon(Icons.campaign_rounded, size: 28, color: colorScheme.primary),
              const SizedBox(width: 16),
              Expanded(
                child: Marquee(
                  text: "🔔 Important: Admissions for 2025 are now open! Apply before the deadline of November 30th. Don't miss out! 🔔",
                  style: TextStyle(color: colorScheme.onSurface, fontSize: 16, fontWeight: FontWeight.w700),
                  velocity: 30, // Adjusted speed for better readability
                  blankSpace: 100, // Reduced blank space
                  pauseAfterRound: const Duration(milliseconds: 1000),
                  startPadding: 10, // Added start padding
                  fadingEdgeStartFraction: 0.1, // Softer fade at start
                  fadingEdgeEndFraction: 0.1, // Softer fade at end
                ),
              ),
              const SizedBox(width: 8),
              Icon(Icons.chevron_right_rounded, size: 28, color: colorScheme.primary),
            ],
          ),
        ),
      ),
    );
  }
}