# VCMS - Copy-Paste Commands Reference

## 🚀 Quick Start Commands

### **Start Web Development Server**
```bash
cd c:\xampp\htdocs\VCMS-application\vcms_application
flutter run -d web-server
```
Then open browser to: **http://localhost:53004**

---

## 📱 Development Commands

### **List Available Devices**
```bash
flutter devices
```

### **Run on Web Server**
```bash
flutter run -d web-server
```

### **Run on Chrome**
```bash
flutter run -d chrome
```

### **Run on Android Emulator/Device**
```bash
flutter run -d android
```

### **Run on iOS Simulator/Device**
```bash
flutter run -d ios
```

### **Run in Release Mode (Production Testing)**
```bash
flutter run --release
```

### **Run with Specific Device**
```bash
flutter run -d <device-id>
```
*Replace `<device-id>` with device ID from `flutter devices`*

---

## 🏗️ Build Commands

### **Build Web (Production)**
```bash
flutter build web --release
```
Output location: `build/web/`

### **Build Android APK**
```bash
flutter build apk --release
```
Output location: `build/app/outputs/flutter-apk/app-release.apk`

### **Build Android App Bundle (Google Play)**
```bash
flutter build appbundle --release
```
Output location: `build/app/outputs/bundle/release/app-release.aab`

### **Build iOS**
```bash
flutter build ios --release
```
Output location: `build/ios/iphoneos/`

### **Build Windows**
```bash
flutter build windows --release
```
Output location: `build/windows/runner/Release/`

### **Build Linux**
```bash
flutter build linux --release
```
Output location: `build/linux/x64/release/bundle/`

### **Build macOS**
```bash
flutter build macos --release
```
Output location: `build/macos/Build/Products/Release/`

---

## 🔧 Maintenance Commands

### **Get/Update Dependencies**
```bash
flutter pub get
```

### **Upgrade Dependencies**
```bash
flutter pub upgrade
```

### **Check Outdated Packages**
```bash
flutter pub outdated
```

### **Clean Build**
```bash
flutter clean
```

### **Check System Setup**
```bash
flutter doctor
```

### **Check Specific Platform**
```bash
flutter doctor -v
```

---

## 🧪 Testing Commands

### **Run All Tests**
```bash
flutter test
```

### **Run Tests with Coverage**
```bash
flutter test --coverage
```

### **Run Specific Test File**
```bash
flutter test test/widget_test.dart
```

---

## 📦 Package Management

### **Add New Package**
```bash
flutter pub add <package-name>
```

### **Add Dev Dependency**
```bash
flutter pub add --dev <package-name>
```

### **Remove Package**
```bash
flutter pub remove <package-name>
```

### **Search for Packages**
```bash
flutter pub search <search-term>
```

---

## 🐛 Debugging Commands

### **Enable Web Debugging**
```bash
flutter run -d web-server --web-port 53004
```

### **View Logs (All)**
```bash
flutter logs
```

### **View Logs (Specific Device)**
```bash
flutter logs -d <device-id>
```

### **Run with Verbose Output**
```bash
flutter run -v
```

### **Analyze Code**
```bash
flutter analyze
```

---

## 🎯 Full Development Workflow

### **Step 1: Initial Setup**
```bash
cd c:\xampp\htdocs\VCMS-application\vcms_application
flutter pub get
flutter doctor
```

### **Step 2: Start Development**
```bash
flutter run -d web-server
```

### **Step 3: During Development (in Flutter terminal)**
Press `r` for hot reload (test UI changes)  
Press `R` for hot restart (reset app state)  
Press `d` to detach  
Press `q` to quit  

### **Step 4: Build for Release**
```bash
# Clean previous builds
flutter clean

# Get fresh dependencies
flutter pub get

# Build for your target platform
flutter build web --release      # Web
flutter build apk --release      # Android
flutter build ios --release      # iOS
```

---

## 🚢 Deployment Commands

### **Web Deployment (Example)**
```bash
# Build web
flutter build web --release

# Navigate to build folder
cd build/web

# Deploy to your hosting service
# (GitHub Pages, Firebase, Netlify, AWS, etc.)
```

### **Android Deployment (Google Play)**
```bash
# Build app bundle
flutter build appbundle --release

# Upload to Google Play Store using your account
# (File: build/app/outputs/bundle/release/app-release.aab)
```

### **iOS Deployment (App Store)**
```bash
# Build for iOS
flutter build ios --release

# Open in Xcode for final configuration
open ios/Runner.xcworkspace

# Archive and upload to App Store through Xcode
```

---

## ⚠️ Troubleshooting Commands

### **Reset Everything**
```bash
flutter clean
flutter pub get
flutter pub upgrade
```

### **Force Web Rebuild**
```bash
flutter clean
flutter pub get
flutter run -d web-server
```

### **Fix Pub Lock Issues**
```bash
rm pubspec.lock
flutter pub get
```

### **Clear Cache**
```bash
flutter pub cache clean
```

### **Update Flutter**
```bash
flutter upgrade
```

---

## 📝 Useful Combinations

### **Complete Dev Setup**
```bash
flutter clean
flutter pub get
flutter pub upgrade
flutter analyze
flutter run -d web-server
```

### **Pre-Deployment Checklist**
```bash
flutter analyze
flutter test
flutter clean
flutter pub get
flutter build web --release
```

### **Quick Test Multiple Platforms**
```bash
# Terminal 1: Web
flutter run -d web-server

# Terminal 2: Android (in new terminal)
flutter run -d android

# Terminal 3: iOS (in new terminal)
flutter run -d ios
```

---

## 💡 Tips

- **Hot Reload is your friend** - Press `r` to see changes instantly
- **Use `flutter doctor`** when things don't work
- **Check `flutter pub outdated`** to keep dependencies fresh
- **Run `flutter clean`** if you get weird build errors
- **Use `--release`** for production builds and performance testing
- **Use `-v` flag** for verbose output when debugging

---

## 🔗 Useful Resources

- Flutter Docs: https://flutter.dev/docs
- Pub.dev: https://pub.dev
- Material Design 3: https://m3.material.io/
- Flutter Channel: https://github.com/flutter/flutter/wiki/Channels

---

**Save this file for easy reference!** 📌
