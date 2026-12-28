import 'package:flutter/material.dart';

class ChiefGuestsScreen extends StatelessWidget {
  const ChiefGuestsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    bool isMobile = screenWidth < 600;

    return Scaffold(
      backgroundColor: Colors.white,
      body: SingleChildScrollView(
        child: Column(
          children: [
            // Header
            Container(
              width: double.infinity,
              padding: EdgeInsets.only(
                top: MediaQuery.of(context).padding.top + 14,
                bottom: 16,
                left: 20,
                right: 20,
              ),
              decoration: const BoxDecoration(
                color: Color(0xFF0000CC),
                borderRadius: BorderRadius.only(
                  bottomLeft: Radius.circular(20),
                  bottomRight: Radius.circular(20),
                ),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(
                    Icons.people_alt_outlined,
                    color: Colors.white,
                    size: isMobile ? 30 : 34,
                  ),
                  SizedBox(width: isMobile ? 12 : 16),
                  Text(
                    'Chief Guests',
                    style: TextStyle(
                      fontSize: isMobile ? 22 : 26,
                      fontWeight: FontWeight.bold,
                      color: Colors.white,
                      height: 1.2,
                    ),
                  ),
                ],
              ),
            ),
            // Quote text
            Container(
              width: double.infinity,
              padding: EdgeInsets.symmetric(
                vertical: isMobile ? 20 : 24,
                horizontal: isMobile ? 16 : 24,
              ),
              child: Column(
                children: [
                  Text(
                    'Your Guidance Lights the Way for Our Success,',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      fontSize: isMobile ? 16 : 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.black87,
                      height: 1.4,
                    ),
                  ),
                  SizedBox(height: isMobile ? 8 : 12),
                  Text(
                    'Our Honorable Chief Guests 🧑🏻‍🎓🧑🏻‍💻',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      fontSize: isMobile ? 16 : 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.black87,
                      height: 1.4,
                    ),
                  ),
                ],
              ),
            ),
            // Chief Guest Cards
            Container(
              color: Colors.white,
              padding: EdgeInsets.all(isMobile ? 16 : 24),
              child: Column(
                children: [
                  _buildChiefGuestCard(
                    name: 'M. Backia Vanaja',
                    role: 'Customer Executive',
                    company: 'Allsec Technologies Ltd',
                    location: 'Bengaluru',
                    batch: 'BCA(2018-2021)',
                    academicYear: '2021-2022',
                    isMobile: isMobile,
                    imagePath: 'assets/images/vanaja1.png',
                    screenWidth: screenWidth,
                  ),
                  SizedBox(height: isMobile ? 16 : 20),
                  _buildChiefGuestCard(
                    name: 'G. Ajith Kumar',
                    role: 'Software Engineer',
                    company: 'Iworks by Palnar',
                    location: 'Trivandrum',
                    batch: 'BCA(2019-2022)',
                    academicYear: '2022-2023',
                    isMobile: isMobile,
                    imagePath: 'assets/images/ajith1.png',
                    screenWidth: screenWidth,
                  ),
                  SizedBox(height: isMobile ? 16 : 20),
                  _buildChiefGuestCard(
                    name: 'S.Mohamed Razool Riyaz',
                    role: 'UI/UX Developer',
                    company: 'Iworks by Palnar',
                    location: 'Trivandrum',
                    batch: 'BCA(2016-2019)',
                    academicYear: '2023-2024',
                    isMobile: isMobile,
                    imagePath: 'assets/images/riyaz1.png',
                    screenWidth: screenWidth,
                  ),
                  SizedBox(height: isMobile ? 16 : 20),
                  _buildChiefGuestCard(
                    name: 'S. Pradeepa',
                    role: 'Data Analyst',
                    company: 'TATA Consultancy services',
                    location: 'Kochi',
                    batch: 'BCA(2020-2023)',
                    academicYear: '2024-2025',
                    isMobile: isMobile,
                    imagePath: 'assets/images/pradeepa1.png',
                    screenWidth: screenWidth,
                  ),
                ],
              ),
            ),
            // === SCROLLING FIX: Add padding at the bottom ===
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  Widget _buildChiefGuestCard({
    required String name,
    required String role,
    required String company,
    required String location,
    required String batch,
    required String academicYear,
    required bool isMobile,
    required String imagePath,
    required double screenWidth,
  }) {
    return Container(
      width: isMobile ? screenWidth * 0.85 : 350,
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.1),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
        border: Border.all(color: Colors.grey.shade200, width: 1),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.center,
        children: [
          Container(
            width: isMobile ? 90 : 110,
            height: isMobile ? 110 : 130,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(8),
              color: Colors.grey.shade200,
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.1),
                  blurRadius: 4,
                  offset: const Offset(0, 2),
                ),
              ],
            ),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(8),
              child: Image.asset(
                imagePath,
                fit: BoxFit.cover,
                errorBuilder: (context, error, stackTrace) {
                  return Icon(Icons.person_outline, size: 50, color: Colors.grey[400]);
                },
              ),
            ),
          ),
          SizedBox(height: isMobile ? 12 : 16),
          SizedBox(
            width: double.infinity,
            child: Text(
              name,
              textAlign: TextAlign.center,
              style: TextStyle(
                fontSize: isMobile ? 16 : 18,
                fontWeight: FontWeight.bold,
                color: const Color.fromARGB(255, 0, 0, 0),
                height: 1.3,
              ),
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
            ),
          ),
          SizedBox(height: isMobile ? 12 : 16),
          Container(
            width: double.infinity,
            padding: EdgeInsets.only(left: isMobile ? 20 : 30),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                _buildDetailRow('Role:', role, isMobile),
                const SizedBox(height: 8),
                _buildDetailRow('Company:', company, isMobile),
                const SizedBox(height: 8),
                _buildDetailRow('Location:', location, isMobile),
                const SizedBox(height: 8),
                _buildDetailRow('Batch:', batch, isMobile),
                const SizedBox(height: 8),
                _buildAcademicYearRow('Academic Year:', academicYear, isMobile),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDetailRow(String label, String value, bool isMobile) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: isMobile ? 100 : 120,
          child: Text(
            label,
            style: TextStyle(
              fontSize: isMobile ? 14 : 16,
              fontWeight: FontWeight.w600,
              color: Colors.grey.shade700,
              height: 1.4,
            ),
          ),
        ),
        SizedBox(width: isMobile ? 8 : 12),
        Expanded(
          child: Text(
            value,
            style: TextStyle(
              fontSize: isMobile ? 14 : 16,
              fontWeight: FontWeight.w400,
              color: Colors.grey.shade800,
              height: 1.4,
            ),
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
          ),
        ),
      ],
    );
  }

  Widget _buildAcademicYearRow(String label, String value, bool isMobile) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: isMobile ? 100 : 120,
          child: Text(
            label,
            style: TextStyle(
              fontSize: isMobile ? 14 : 16,
              fontWeight: FontWeight.w600,
              color: Colors.grey.shade700,
              height: 1.4,
            ),
          ),
        ),
        SizedBox(width: isMobile ? 8 : 12),
        Expanded(
          child: Text(
            value,
            style: TextStyle(
              fontSize: isMobile ? 14 : 16,
              fontWeight: FontWeight.w400,
              color: Colors.grey.shade800,
              height: 1.4,
            ),
            maxLines: 1,
            overflow: TextOverflow.visible,
          ),
        ),
      ],
    );
  }
}