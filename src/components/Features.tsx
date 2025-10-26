import { FileText, CreditCard, Package, MapPin, Shield, Headphones } from "lucide-react";
import { Card, CardContent } from "@/components/ui/card";
import prescriptionIcon from "@/assets/prescription-icon.png";
import deliveryIcon from "@/assets/delivery-icon.png";
import paymentIcon from "@/assets/payment-icon.png";

const features = [
  {
    icon: FileText,
    title: "Easy Prescription Upload",
    description: "Simply upload your prescription and our pharmacists will verify it for you",
  },
  {
    icon: Package,
    title: "Wide Medicine Range",
    description: "Access to thousands of medicines and healthcare products",
  },
  {
    icon: CreditCard,
    title: "Secure Payments",
    description: "Multiple payment options with bank-level security",
  },
  {
    icon: MapPin,
    title: "Real-Time Tracking",
    description: "Track your order from pharmacy to your doorstep",
  },
  {
    icon: Shield,
    title: "Verified Pharmacies",
    description: "All medicines sourced from licensed and certified pharmacies",
  },
  {
    icon: Headphones,
    title: "24/7 Support",
    description: "Round-the-clock customer support for all your queries",
  },
];

const Features = () => {
  return (
    <section id="features" className="py-16 md:py-24 bg-muted/30">
      <div className="container mx-auto px-4">
        <div className="text-center max-w-3xl mx-auto mb-12">
          <h2 className="text-3xl md:text-4xl font-bold mb-4">
            Why Choose{" "}
            <span className="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
              MEDICO
            </span>
          </h2>
          <p className="text-lg text-muted-foreground">
            Experience seamless medicine delivery with advanced features designed for your convenience
          </p>
        </div>
        
        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          {features.map((feature, index) => (
            <Card 
              key={index} 
              className="border-border hover:border-primary/50 transition-all duration-300 hover:shadow-lg group"
            >
              <CardContent className="p-6 space-y-4">
                <div className="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <feature.icon className="w-7 h-7 text-primary" />
                </div>
                <h3 className="text-xl font-semibold">{feature.title}</h3>
                <p className="text-muted-foreground">{feature.description}</p>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Features;
